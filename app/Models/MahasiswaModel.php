<?php
// Let's modify the MahasiswaModel so that its pagination uses the custom template by default
namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nama', 'nim', 'ipk', 'penghasilan_orangtua', 'jumlah_tanggungan', 'prestasi'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    protected $validationRules = [
        'nama'                 => 'required|min_length[3]|max_length[200]',
        'nim'                  => 'required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim,id,{id}]',
        'ipk'                  => 'required|decimal|greater_than_equal_to[0.00]|less_than_equal_to[4.00]',
        'penghasilan_orangtua' => 'required|integer|greater_than_equal_to[0]',
        'jumlah_tanggungan'    => 'required|integer|greater_than_equal_to[0]',
        'prestasi'             => 'required|integer|in_list[1,2,3,4,5]',
    ];

    protected $validationMessages = [
        'nim' => ['is_unique' => 'NIM sudah terdaftar di sistem.'],
        'ipk' => ['less_than_equal_to' => 'IPK tidak boleh lebih dari 4.00.'],
    ];

    public function getWithSearch(?string $search = null): object
    {
        if ($search) {
            $this->groupStart()
                 ->like('nama', $search)
                 ->orLike('nim', $search)
                 ->groupEnd();
        }
        return $this->orderBy('nama', 'ASC');
    }
}
