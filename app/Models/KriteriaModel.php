<?php

namespace App\Models;

use CodeIgniter\Model;

class KriteriaModel extends Model
{
    protected $table         = 'kriteria';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['kode_kriteria', 'nama_kriteria', 'bobot', 'tipe'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    protected $validationRules = [
        'kode_kriteria' => 'required|max_length[10]|is_unique[kriteria.kode_kriteria,id,{id}]',
        'nama_kriteria' => 'required|min_length[3]|max_length[200]',
        'bobot'         => 'required|decimal|greater_than[0]|less_than_equal_to[1]',
        'tipe'          => 'required|in_list[benefit,cost]',
    ];

    protected $validationMessages = [
        'kode_kriteria' => ['is_unique' => 'Kode kriteria sudah digunakan.'],
        'bobot'         => [
            'greater_than'       => 'Bobot harus lebih dari 0.',
            'less_than_equal_to' => 'Bobot tidak boleh lebih dari 1 (100%).',
        ],
    ];

    /**
     * Get total bobot of all kriteria.
     * Should equal 1.0 (100%) for valid SAW calculation.
     */
    public function getTotalBobot(): float
    {
        $result = $this->db->table($this->table)->selectSum('bobot')->get()->getRow();
        return $result ? round((float) $result->bobot, 4) : 0.0;
    }

    /**
     * Validate that total bobot of all kriteria equals 1.0
     * excluding a given kriteria id (useful when editing).
     */
    public function isTotalBobotValid(float $newBobot = 0, ?int $excludeId = null): bool
    {
        $builder = $this->db->table($this->table)->selectSum('bobot');
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        $result   = $builder->get()->getRow();
        $existing = $result ? (float) $result->bobot : 0.0;
        $total    = round($existing + $newBobot, 4);

        return $total <= 1.0001; // allow tiny float rounding
    }
}
