<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilModel extends Model
{
    protected $table         = 'hasil';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['mahasiswa_id', 'nilai_preferensi', 'ranking'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    /**
     * Get ranking list joined with mahasiswa data.
     * FUNGSI PENTING: Menarik seluruh data tabel hasil dan digabungkan (JOIN) 
     * dengan identitas mahasiswa. Data secara otomatis diurutkan (ASC) berdasarkan ranking.
     */
    public function getRanking($limit = null): array
    {
        $builder = $this->db->table($this->table . ' h')
            ->select('h.*, m.nama, m.nim, m.ipk, m.penghasilan_orangtua, m.jumlah_tanggungan, m.prestasi')
            ->join('mahasiswa m', 'm.id = h.mahasiswa_id')
            ->orderBy('h.ranking', 'ASC');
            
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get detail hasil for one mahasiswa, with penilaian breakdown.
     * FUNGSI PENTING: Digunakan untuk mengambil riwayat / jejak (Trace) kalkulasi
     * metode SAW secara rinci untuk satu mahasiswa berdasarkan ID-nya.
     */
    public function getDetailByMahasiswa(int $mahasiswaId): array
    {
        $hasil = $this->db->table($this->table . ' h')
            ->select('h.*, m.nama, m.nim')
            ->join('mahasiswa m', 'm.id = h.mahasiswa_id')
            ->where('h.mahasiswa_id', $mahasiswaId)
            ->get()->getRowArray();

        if (! $hasil) return [];

        // Get penilaian detail
        $hasil['penilaian'] = $this->db->table('penilaian p')
            ->select('p.nilai, k.kode_kriteria, k.nama_kriteria, k.bobot, k.tipe')
            ->join('kriteria k', 'k.id = p.kriteria_id')
            ->where('p.mahasiswa_id', $mahasiswaId)
            ->orderBy('k.kode_kriteria', 'ASC')
            ->get()->getResultArray();

        return $hasil;
    }

    /**
     * Clear all hasil before recalculation.
     * FUNGSI PENTING: Dijalankan persis SEBELUM sistem melakukan perhitungan SAW baru.
     * Ini bertugas mengosongkan / me-reset (truncate) tabel hasil yang lama.
     */
    public function clearAll(): void
    {
        $this->db->table($this->table)->truncate();
    }

    /**
     * Bulk insert hasil.
     * FUNGSI PENTING: Menyimpan banyak baris (batch) data hasil akhir SAW sekaligus ke database
     * dalam satu kali eksekusi, menjadikannya jauh lebih efisien untuk jumlah pelamar yang besar.
     */
    public function insertBatchHasil(array $data): void
    {
        $now = date('Y-m-d H:i:s');
        foreach ($data as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }
        $this->db->table($this->table)->insertBatch($data);
    }

    /**
     * Get average nilai preferensi.
     */
    public function getAvgPreferensi(): float
    {
        $result = $this->db->table($this->table)->selectAvg('nilai_preferensi')->get()->getRow();
        return $result ? round((float) $result->nilai_preferensi, 4) : 0.0;
    }
}
