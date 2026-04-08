<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\HasilModel;
use App\Models\PenilaianModel;

class MahasiswaController extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');

        $data = [
            'title'     => 'Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->getWithSearch($search)->paginate(10, 'mahasiswa'),
            'pager'     => $this->mahasiswaModel->pager,
            'search'    => $search,
            'currentPage' => $this->request->getVar('page_mahasiswa') ? $this->request->getVar('page_mahasiswa') : 1
        ];

        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Mahasiswa'
        ];
        return view('mahasiswa/create', $data);
    }

    public function store()
    {
        // LOGIKA VALIDASI SIMPAN DATA KEAMANAN SERVER:
        // Sistem memanggil 'rules' (syarat) validasi (misal: NIM tak boleh sama, form diwajibkan angka).
        // Jika form isian tidak lolos aturan, server secara paksa menolak menyimpan agar database tidak rusak/error.
        // Get validation rules from model
        $rules = config('Validation')->getRuleGroup('mahasiswa') ?? [];
        // If not defined in Config\Validation, fallback to model's properties (CI4 standard behavior)
        if (empty($rules)) {
            $rules = $this->mahasiswaModel->getValidationRules();
        }

        if (! $this->validate($rules, $this->mahasiswaModel->getValidationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->save([
            'nama'                 => strip_tags($this->request->getPost('nama')),
            'nim'                  => strip_tags($this->request->getPost('nim')),
            'ipk'                  => $this->request->getPost('ipk'),
            'penghasilan_orangtua' => $this->request->getPost('penghasilan_orangtua'),
            'jumlah_tanggungan'    => $this->request->getPost('jumlah_tanggungan'),
            'prestasi'             => $this->request->getPost('prestasi'),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mhs = $this->mahasiswaModel->find($id);

        if (! $mhs) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Data Mahasiswa',
            'mahasiswa' => $mhs
        ];

        return view('mahasiswa/edit', $data);
    }

    public function update($id)
    {
        // Change rule for NIM to allow same NIM on update
        $rules = $this->mahasiswaModel->getValidationRules();
        $rules['nim'] = "required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim,id,{$id}]";

        if (! $this->validate($rules, $this->mahasiswaModel->getValidationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->update($id, [
            'nama'                 => strip_tags($this->request->getPost('nama')),
            'nim'                  => strip_tags($this->request->getPost('nim')),
            'ipk'                  => $this->request->getPost('ipk'),
            'penghasilan_orangtua' => $this->request->getPost('penghasilan_orangtua'),
            'jumlah_tanggungan'    => $this->request->getPost('jumlah_tanggungan'),
            'prestasi'             => $this->request->getPost('prestasi'),
        ]);

        // LOGIKA RESET KALKULASI PADA SAAT UPDATE:
        // Sangat Penting! Jika profil / data krusial mahasiswa diedit, pastinya hasil perhitungan sebelumnya sudah tidak akurat.
        // Maka dari itu, skrip memanggil `clearAll()` untuk menyapu bersih hasil yang lama, memaksa hitung ulang.
        // Nullify hasil perhitungan if data is updated as it might change the ranking result
        $hasilModel = new HasilModel();
        $hasilModel->clearAll();

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui. Karena ada perubahan data, perhitungan hasil SAW telah di-reset.');
    }

    public function delete($id)
    {
        // CodeIgniter 4 uses HTTP DELETE method logic in routes, 
        // we handle the request securely since CSRF is globally active.
        $this->mahasiswaModel->delete($id);
        
        // Also clear hasil mapping 
        $hasilModel = new HasilModel();
        $hasilModel->clearAll();

        // In a real API we might return JSON, but here we'll redirect
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
