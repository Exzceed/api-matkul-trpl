<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;

class MatkulClient extends BaseController
{
    private $validApiToken = 'SIAKAD-TRPL-2026';

    public function index()
    {
        $model = new MataKuliahModel();
        $data['matkul'] = $model
            ->orderBy('semester', 'ASC')
            ->orderBy('kode_matkul', 'ASC')
            ->findAll();

        $data['apiToken'] = $this->validApiToken;
        return view('matkul_view', $data);
    }

    public function simpan()
    {
        $tokenInput = trim((string) $this->request->getPost('api_token'));

        if ($tokenInput !== $this->validApiToken) {
            return redirect()->to('/matkul-web')->with('gagal', 'Autentikasi Gagal: API Token tidak valid!');
        }

        $rules = [
            'kode_matkul' => 'required|max_length[20]|is_unique[mata_kuliah.kode_matkul]',
            'nama_matkul' => 'required|min_length[3]|max_length[150]',
            'semester'    => 'required|in_list[1,3,5,7]'
        ];

        if (!$this->validate($rules)) {
            $errors = implode(', ', $this->validator->getErrors());
            return redirect()->to('/matkul-web')->with('gagal', $errors);
        }

       $model = new MataKuliahModel();
        $model->insert([
            'kode_matkul'    => strtoupper(trim($this->request->getPost('kode_matkul'))),
            'nama_matkul'    => trim($this->request->getPost('nama_matkul')),
            'sks'            => (int) $this->request->getPost('sks'),
            'semester'       => (int) $this->request->getPost('semester'),
            'tahun_akademik' => '2026/2027',
        ]);

        return redirect()->to('/matkul-web')->with('sukses', 'Mata kuliah baru berhasil disimpan ke database dan API publik!');
    }
}