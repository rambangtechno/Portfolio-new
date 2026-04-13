<?php

namespace App\Controllers;
use App\Models\ProfileModel;
use App\Models\ProjectModel;

class Home extends BaseController
{
    public function index()
    {
        $profileModel = new ProfileModel();
        $projectModel = new ProjectModel();

        $data = [
            'profile'  => $profileModel->first(), // Ambil data baris pertama
            'projects' => $projectModel->findAll() // Ambil semua data proyek
        ];

        return view('index', $data);
    }
}