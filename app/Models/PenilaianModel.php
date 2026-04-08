<?php

namespace App\Models;

use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table         = 'penilaian';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['mahasiswa_id', 'kriteria_id', 'nilai'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    /**
     * Get all penilaian for a specific mahasiswa, joined with kriteria info.
     */
    public function getByMahasiswa(int $mahasiswaId): array
    {
        return $this->db->table($this->table . ' p')
            ->select('p.*, k.nama_kriteria, k.kode_kriteria, k.tipe, k.bobot')
            ->join('kriteria k', 'k.id = p.kriteria_id')
            ->where('p.mahasiswa_id', $mahasiswaId)
            ->orderBy('k.kode_kriteria', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Get full decision matrix: array indexed by [mahasiswa_id][kriteria_id] = nilai
     * LOGIKA MATEMATIKA SAW (Matriks Keputusan):
     * Mengubah data flat (tabel biasa di database) menjadi bentuk Array Matriks matematika 2 dimensi.
     * Barisnya adalah kumpulan mahasiswa, dan kolom-kolomnya berisi nilai setiap kriteria.
     */
    public function getMatriksKeputusan(): array
    {
        $rows = $this->db->table($this->table)
            ->select('mahasiswa_id, kriteria_id, nilai')
            ->get()->getResultArray();

        $matriks = [];
        foreach ($rows as $row) {
            $matriks[$row['mahasiswa_id']][$row['kriteria_id']] = (float) $row['nilai'];
        }

        return $matriks;
    }

    /**
     * Upsert (insert or update) penilaian for a mahasiswa.
     * FUNGSI PINTAR (UPSERT = Update + Insert):
     * Cek data ke database. Jika nilai sebelumnya sudah pernah ada, lakukan UPDATE (timpa nilai).
     * Namun jika ini pertama kali panitia mengisi nilainya, lakukan INSERT (entri baru).
     */
    public function upsert(int $mahasiswaId, int $kriteriaId, float $nilai): void
    {
        $existing = $this->where('mahasiswa_id', $mahasiswaId)
                         ->where('kriteria_id', $kriteriaId)
                         ->first();

        $now = date('Y-m-d H:i:s');
        if ($existing) {
            $this->update($existing['id'], ['nilai' => $nilai, 'updated_at' => $now]);
        } else {
            $this->insert([
                'mahasiswa_id' => $mahasiswaId,
                'kriteria_id'  => $kriteriaId,
                'nilai'        => $nilai,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }
    }

    /**
     * Check if a mahasiswa has penilaian for all existing kriteria.
     */
    public function isLengkap(int $mahasiswaId): bool
    {
        $totalKriteria = $this->db->table('kriteria')->countAllResults();
        $totalPenilaian = $this->where('mahasiswa_id', $mahasiswaId)->countAllResults();

        return $totalKriteria > 0 && $totalPenilaian >= $totalKriteria;
    }

    /**
     * Get summary: how many mahasiswa have complete penilaian vs total.
     */
    public function getSummary(): array
    {
        $totalMhs      = $this->db->table('mahasiswa')->countAllResults();
        $totalKriteria = $this->db->table('kriteria')->countAllResults();

        if ($totalKriteria === 0) {
            return ['total' => $totalMhs, 'lengkap' => 0, 'belum' => $totalMhs];
        }

        $result = $this->db->query("
            SELECT COUNT(*) as lengkap
            FROM mahasiswa m
            WHERE (SELECT COUNT(*) FROM penilaian p WHERE p.mahasiswa_id = m.id) = {$totalKriteria}
        ")->getRow();

        $lengkap = $result ? (int) $result->lengkap : 0;

        return [
            'total'   => $totalMhs,
            'lengkap' => $lengkap,
            'belum'   => $totalMhs - $lengkap,
        ];
    }
}
