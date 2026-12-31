<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $keyword = trim((string) $this->request->getGet('q'));

        if ($keyword !== '') {
            $mahasiswa = $model
                ->groupStart()
                ->like('nim', $keyword)
                ->orLike('nama', $keyword)
                ->orLike('prodi', $keyword)
                ->groupEnd()
                ->findAll();
        } else {
            $mahasiswa = $model->findAll();
        }

        $data = [
            'mahasiswa' => $mahasiswa,
            'keyword'   => $keyword,
        ];

        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
    {
        $model = new MahasiswaModel();
        $data = [
            'nim'   => $this->request->getPost('nim'),
            'nama'  => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi'),
            'ipk'   => $this->request->getPost('ipk'),
        ];

        $model->insert($data);

        return redirect()->to('/mahasiswa');
    }
}
