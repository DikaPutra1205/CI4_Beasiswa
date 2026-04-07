<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\KriteriaModel;
use App\Models\HasilModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $mahasiswaModel = new MahasiswaModel();
        $kriteriaModel = new KriteriaModel();
        $hasilModel = new HasilModel();

        // 1. Statistik Dasar
        $totalMahasiswa = $mahasiswaModel->countAllResults();
        $totalKriteria  = $kriteriaModel->countAllResults();
        $rataRataNilai  = $hasilModel->getAvgPreferensi();

        // 2. Data Top 5
        $topRanking = $hasilModel->where('ranking <=', 5)->orderBy('ranking', 'ASC')->getRanking();

        // 3. Data untuk Chart (Distribusi Nilai)
        $hasilAll = $hasilModel->findAll();
        $chartData = [
             '>= 0.8' => 0,
             '0.6 - 0.79' => 0,
             '0.4 - 0.59' => 0,
             '< 0.4' => 0
        ];

        foreach ($hasilAll as $h) {
            $val = (float) $h['nilai_preferensi'];
            if ($val >= 0.8) $chartData['>= 0.8']++;
            else if ($val >= 0.6) $chartData['0.6 - 0.79']++;
            else if ($val >= 0.4) $chartData['0.4 - 0.59']++;
            else $chartData['< 0.4']++;
        }

        $data = [
            'title'          => 'Dashboard SPK',
            'totalMahasiswa' => $totalMahasiswa,
            'totalKriteria'  => $totalKriteria,
            'rataRataNilai'  => $rataRataNilai,
            'topRanking'     => $topRanking,
            'chartData'      => $chartData
        ];

        return view('dashboard/index', $data);
    }
}
