<?php

namespace App\Controllers;

use App\Models\MasterModel;

class MasterController extends BaseController
{
    protected $masterModel;

    public function __construct()
    {
        $this->masterModel = new MasterModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Data Master',
            'kategori' => $this->masterModel->setTabel('kategori')->findAll(),
            'lokasi'   => $this->masterModel->setTabel('lokasi')->findAll()
        ];
        return view('master/index', $data);
    }

    public function store($jenis)
    {
        $data = $this->request->getPost();
        
        if($jenis == 'kategori' || $jenis == 'lokasi') {
            $this->masterModel->setTabel($jenis)->insert($data);
            return redirect()->to('/master')->with('success', 'Data berhasil ditambahkan');
        }
        return redirect()->back()->with('error', 'Jenis data tidak valid');
    }

    public function delete($jenis, $id)
    {
        $this->masterModel->setTabel($jenis)->delete($id);
        return redirect()->to('/master')->with('success', 'Data berhasil dihapus');
    }
}