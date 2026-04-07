<?php

namespace App\Controllers;

use App\Models\KriteriaModel;
use App\Models\HasilModel;

class KriteriaController extends BaseController
{
    protected $kriteriaModel;

    public function __construct()
    {
        $this->kriteriaModel = new KriteriaModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Data Kriteria',
            'kriteria'   => $this->kriteriaModel->findAll(),
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];

        return view('kriteria/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kriteria',
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];
        return view('kriteria/create', $data);
    }

    public function store()
    {
        $rules = $this->kriteriaModel->getValidationRules();

        if (! $this->validate($rules, $this->kriteriaModel->getValidationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bobot = (float) $this->request->getPost('bobot');
        
        if (! $this->kriteriaModel->isTotalBobotValid($bobot)) {
            $sisa = 1.0 - $this->kriteriaModel->getTotalBobot();
            $sisa = max(0, $sisa);
            return redirect()->back()->withInput()->with('error', "Penambahan gagal. Total bobot akan melebihi 100%. Sisa porsi bobot yang tersedia adalah {$sisa}.");
        }

        $this->kriteriaModel->save([
            'kode_kriteria' => strtoupper(strip_tags($this->request->getPost('kode_kriteria'))),
            'nama_kriteria' => strip_tags($this->request->getPost('nama_kriteria')),
            'bobot'         => $bobot,
            'tipe'          => $this->request->getPost('tipe'),
        ]);

        $this->resetHasil();

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $krit = $this->kriteriaModel->find($id);

        if (! $krit) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'    => 'Edit Kriteria',
            'kriteria' => $krit,
            'totalBobot' => $this->kriteriaModel->getTotalBobot()
        ];

        return view('kriteria/edit', $data);
    }

    public function update($id)
    {
        $rules = $this->kriteriaModel->getValidationRules();
        $rules['kode_kriteria'] = "required|max_length[10]|is_unique[kriteria.kode_kriteria,id,{$id}]";

        if (! $this->validate($rules, $this->kriteriaModel->getValidationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bobot = (float) $this->request->getPost('bobot');

        if (! $this->kriteriaModel->isTotalBobotValid($bobot, $id)) {
            return redirect()->back()->withInput()->with('error', 'Update gagal. Total bobot (bersama kriteria lain) akan melebihi 100%.');
        }

        $this->kriteriaModel->update($id, [
            'kode_kriteria' => strtoupper(strip_tags($this->request->getPost('kode_kriteria'))),
            'nama_kriteria' => strip_tags($this->request->getPost('nama_kriteria')),
            'bobot'         => $bobot,
            'tipe'          => $this->request->getPost('tipe'),
        ]);

        $this->resetHasil();

        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->kriteriaModel->delete($id);
        $this->resetHasil();
        return redirect()->to('/kriteria')->with('success', 'Data kriteria berhasil dihapus.');
    }

    private function resetHasil()
    {
        $hasilModel = new HasilModel();
        $hasilModel->clearAll();
    }
}
