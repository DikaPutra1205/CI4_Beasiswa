<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\HasilModel;
use CodeIgniter\API\ResponseTrait;

class ApiController extends BaseController
{
    use ResponseTrait;

    public function mahasiswa()
    {
        $limit = $this->request->getGet('limit') ?? 50;
        
        $mhsModel = new MahasiswaModel();
        $data = $mhsModel->orderBy('nama', 'ASC')->findAll($limit);

        return $this->respond([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    public function hasil()
    {
        $hasilModel = new HasilModel();
        $ranking = $hasilModel->getRanking();

        return $this->respond([
            'status' => 'success',
            'data'   => $ranking
        ]);
    }
}
