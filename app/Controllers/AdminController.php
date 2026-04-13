<?php

namespace App\Controllers;
use App\Models\ProjectModel;

class Admin extends BaseController
{
    protected $projectModel;

    public function __construct() {
        $this->projectModel = new ProjectModel();
    }

    public function index() {
        $data = [
            'title' => 'Dashboard Admin',
            'projects' => $this->projectModel->findAll()
        ];
        return view('admin/index', $data);
    }

    public function tambah() {
        return view('admin/tambah');
    }

    public function simpan() {
        $this->projectModel->save([
            'judul'       => $this->request->getPost('judul'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'link_github' => $this->request->getPost('link_github')
        ]);

        return redirect()->to('/admin');
    }

    public function hapus($id) {
        $this->projectModel->delete($id);
        return redirect()->to('/admin');
    }
}