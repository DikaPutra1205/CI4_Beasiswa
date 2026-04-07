<?php

namespace App\Controllers;

use App\Models\PenilaianModel;
use App\Models\MahasiswaModel;
use App\Models\KriteriaModel;
use App\Models\HasilModel;

class PenilaianController extends BaseController
{
    protected $penilaianModel;
    protected $mahasiswaModel;
    protected $kriteriaModel;

    public function __construct()
    {
        $this->penilaianModel = new PenilaianModel();
        $this->mahasiswaModel = new MahasiswaModel();
        $this->kriteriaModel  = new KriteriaModel();
    }

    public function index()
    {
        // Get paginated mahasiswa to avoid giant tables
        $mahasiswa = $this->mahasiswaModel->paginate(15, 'mahasiswa');
        $pager     = $this->mahasiswaModel->pager;

        $kriteriaList = $this->kriteriaModel->orderBy('kode_kriteria', 'ASC')->findAll();
        $matriks      = $this->penilaianModel->getMatriksKeputusan();
        $summary      = $this->penilaianModel->getSummary();

        $data = [
            'title'        => 'Matriks Penilaian',
            'mahasiswa'    => $mahasiswa,
            'pager'        => $pager,
            'kriteriaList' => $kriteriaList,
            'matriks'      => $matriks,
            'summary'      => $summary
        ];

        return view('penilaian/index', $data);
    }

    public function edit($mahasiswaId)
    {
        $mhs = $this->mahasiswaModel->find($mahasiswaId);
        if (! $mhs) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $kriteriaList = $this->kriteriaModel->orderBy('kode_kriteria', 'ASC')->findAll();
        // Load existing penilaian map for this student
        $matriks = $this->penilaianModel->getMatriksKeputusan();
        $nilaiExist = $matriks[$mahasiswaId] ?? [];

        $data = [
            'title'        => 'Input Penilaian Mahasiswa',
            'mahasiswa'    => $mhs,
            'kriteriaList' => $kriteriaList,
            'nilaiExist'   => $nilaiExist
        ];

        return view('penilaian/edit', $data);
    }

    public function update($mahasiswaId)
    {
        $mhs = $this->mahasiswaModel->find($mahasiswaId);
        if (! $mhs) {
            return redirect()->back()->with('error', 'Mahasiswa tidak ditemukan.');
        }

        $nilaiPost = $this->request->getPost('nilai'); // Expecting array: nilai[kriteriaId] = value

        if (! is_array($nilaiPost)) {
            return redirect()->back()->with('error', 'Format data tidak valid.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($nilaiPost as $kriteriaId => $val) {
            $this->penilaianModel->upsert($mahasiswaId, (int) $kriteriaId, (float) $val);
        }

        // Jika merubah penilaian, hapus data hasil agar dihitung ulang
        $hasilModel = new HasilModel();
        $hasilModel->clearAll();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan penilaian.');
        }

        return redirect()->to('/penilaian')->with('success', 'Penilaian untuk ' . esc($mhs['nama']) . ' berhasil disimpan.');
    }
}
