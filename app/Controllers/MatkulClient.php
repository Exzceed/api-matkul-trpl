<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;

class MatkulClient extends BaseController
{
    private $validApiToken = 'SIAKAD-TRPL-2026';

    public function index()
    {
        $model = new MataKuliahModel();
        $data['matkul'] =$model
            ->orderBy('semester', 'ASC')
            ->orderBy('kode_matkul', 'ASC')
            ->findAll();

        $data['apiToken'] =$this->validApiToken;
        return view('matkul_view', $data);
    }

    public function simpan()
    {
        $tokenInput = trim((string)$this->request->getPost('api_token'));

        if ($tokenInput !==$this->validApiToken) {
            return redirect()->to('/matkul-web')->with('gagal', 'Autentikasi Gagal: API Token tidak valid!');
        }

        $rules = [
            'kode_matkul' => 'required|max_length[20]|is_unique[mata_kuliah.kode_matkul]',
            'nama_matkul' => 'required|min_length[3]|max_length[150]',
            'semester'    => 'required|in_list[1,3,5,7]'
        ];

        if (!$this->validate($rules)) {
            $errors = implode(', ',$this->validator->getErrors());
            return redirect()->to('/matkul-web')->with('gagal', $errors);
        }

        $model = new MataKuliahModel();$model->insert([
            'kode_matkul'    => strtoupper(trim($this->request->getPost('kode_matkul'))),
            'nama_matkul'    => trim($this->request->getPost('nama_matkul')),
            'sks'            => (int) $this->request->getPost('sks'),
            'semester'       => (int) $this->request->getPost('semester'),
            'tahun_akademik' => '2026/2027',
        ]);

        return redirect()->to('/matkul-web')->with('sukses', 'Mata kuliah baru berhasil disimpan ke database dan API publik!');
    }

    // Proxy Server-Side untuk menembus blokir CORS lintas kelompok
// Proxy Server-Side dengan dukungan Bearer Token & Anti-CORS
    public function proxyApi()
    {
        $url   = trim((string) $this->request->getGet('url'));
        $token = trim((string) $this->request->getGet('token'));

        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false, 'error' => 'URL tidak valid']);
        }

        $headers = [
            'Accept: application/json',
            'User-Agent: Portal-API-TRPL-Klp3/1.0'
        ];

        if ($token !== '') {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 12,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => $headers
        ]);

        $body     = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($body === false || $httpCode >= 400 || $httpCode === 0) {
            return $this->response->setStatusCode($httpCode ?: 502)->setJSON([
                'status' => false,
                'error'  => $curlErr ?: "HTTP Status $httpCode dari $url"
            ]);
        }

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/json')
            ->setBody($body);
    }
}