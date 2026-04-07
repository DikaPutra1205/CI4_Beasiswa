<?php

namespace App\Libraries;

use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\HasilModel;
use App\Models\MahasiswaModel;
use CodeIgniter\Log\Logger;

class SawService
{
    protected $kriteriaModel;
    protected $penilaianModel;
    protected $hasilModel;
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->hasilModel     = new HasilModel();
        $this->mahasiswaModel = new MahasiswaModel();
    }

    /**
     * Jalankan proses perhitungan algoritma SAW secara penuh.
     * @return array [ 'status' => bool, 'message' => string ]
     */
    public function calculate(): array
    {
        log_message('info', '[SAW] Proses perhitungan SAW dimulai.');

        try {
            // 1. Validasi Total Bobot Kriteria
            $totalBobot = $this->kriteriaModel->getTotalBobot();
            if (abs($totalBobot - 1.0) > 0.0001) {
                $msg = "Perhitungan dibatalkan: Total bobot kriteria tidak sama dengan 1 (Saat ini: {$totalBobot})";
                log_message('error', '[SAW] ' . $msg);
                return ['status' => false, 'message' => $msg];
            }

            // 2. Ambil Data Kriteria
            $kriteriaRows = $this->kriteriaModel->findAll();
            if (empty($kriteriaRows)) {
                $msg = "Perhitungan dibatalkan: Data kriteria kosong.";
                log_message('error', '[SAW] ' . $msg);
                return ['status' => false, 'message' => $msg];
            }

            // 3. Ambil Data Matriks Keputusan (Penilaian)
            $matriks = $this->penilaianModel->getMatriksKeputusan();
            if (empty($matriks)) {
                $msg = "Perhitungan dibatalkan: Belum ada data penilaian sama sekali.";
                log_message('error', '[SAW] ' . $msg);
                return ['status' => false, 'message' => $msg];
            }

            // Validasi: Pastikan semua mahasiswa yang memiliki penilaian, nilainya lengkap
            $totalKriteria = count($kriteriaRows);
            $mahasiswaIdsToCalculate = array_keys($matriks);

            foreach ($matriks as $idMhs => $nilaiKriteria) {
                if (count($nilaiKriteria) < $totalKriteria) {
                    $mhs = $this->mahasiswaModel->find($idMhs);
                    $namaMhs = $mhs ? $mhs['nama'] : "ID {$idMhs}";
                    $msg = "Perhitungan dibatalkan: Nilai mahasiswa {$namaMhs} belum lengkap untuk semua kriteria.";
                    log_message('error', '[SAW] ' . $msg);
                    return ['status' => false, 'message' => $msg];
                }
            }

            // 4. Cari Max dan Min per Kriteria
            $maxMin = [];
            foreach ($kriteriaRows as $k) {
                $kId = $k['id'];
                $kolomNilai = [];
                foreach ($matriks as $idMhs => $nilaiKriteria) {
                    // Handle nilai null jadi 0
                    $val = isset($nilaiKriteria[$kId]) ? (float)$nilaiKriteria[$kId] : 0.0;
                    $kolomNilai[] = $val;
                }
                
                $maxMin[$kId] = [
                    'max' => empty($kolomNilai) ? 0 : max($kolomNilai),
                    'min' => empty($kolomNilai) ? 0 : min($kolomNilai),
                ];
            }

            // 5. Normalisasi Matriks & Hitung Preferensi
            $preferensi = [];
            
            foreach ($matriks as $idMhs => $nilaiKriteria) {
                $totalNilaiPreferensi = 0.0;

                foreach ($kriteriaRows as $k) {
                    $kId   = $k['id'];
                    $tipe  = $k['tipe'];
                    $bobot = (float) $k['bobot'];
                    $nilai = isset($nilaiKriteria[$kId]) ? (float)$nilaiKriteria[$kId] : 0.0;
                    
                    $normalisasi = 0.0;

                    if ($tipe === 'benefit') {
                        $max = $maxMin[$kId]['max'];
                        if ($max > 0) { // Pencegahan Divide by Zero
                            $normalisasi = $nilai / $max;
                        }
                    } else if ($tipe === 'cost') {
                        $min = $maxMin[$kId]['min'];
                        if ($nilai > 0) { // Pencegahan Divide by Zero
                            $normalisasi = $min / $nilai;
                        } else {
                            // Jika nilai cost 0, normalisasi di-set 0 atau logic lain (biasanya tidak masuk akal jika cost 0)
                            $normalisasi = 0;
                        }
                    }

                    // V = (Bobot * R)
                    $sebagian = $bobot * $normalisasi;
                    $totalNilaiPreferensi += $sebagian;
                }

                $preferensi[] = [
                    'mahasiswa_id'     => $idMhs,
                    'nilai_preferensi' => $totalNilaiPreferensi
                ];
            }

            // 6. Ranking (Sort descending berdasarkan nilai_preferensi)
            usort($preferensi, function ($a, $b) {
                return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
            });

            // Tambahkan flag ranking
            $rank = 1;
            $hasilData = [];
            foreach ($preferensi as $p) {
                $hasilData[] = [
                    'mahasiswa_id'     => $p['mahasiswa_id'],
                    'nilai_preferensi' => $p['nilai_preferensi'],
                    'ranking'          => $rank
                ];
                $rank++;
            }

            // 7. Simpan ke database (Mulai Transaksi)
            $db = \Config\Database::connect();
            $db->transStart();

            $this->hasilModel->clearAll(); // Kosongkan tabel hasil
            if (!empty($hasilData)) {
                $this->hasilModel->insertBatchHasil($hasilData);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menyimpan hasil perhitungan ke database.');
            }

            log_message('info', '[SAW] Perhitungan SAW berhasil diselesaikan.');
            return ['status' => true, 'message' => 'Perhitungan nilai preferensi dan ranking berhasil.'];

        } catch (\Exception $e) {
            $msg = 'Terjadi kesalahan sistem saat proses perhitungan SAW: ' . $e->getMessage();
            log_message('error', '[SAW] ' . $msg);
            
            // Re-throw the error or just return false
            return ['status' => false, 'message' => $msg];
        }
    }
}
