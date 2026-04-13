<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PortfolioSeeder extends Seeder
{
public function run()
{
    $data = [
        'nama' => 'Alanda Randa',
        'bio'  => 'Mahasiswa Informatika Poltesa. Web Developer antusias.',
    ];
    $this->db->table('profile')->insert($data);

    $project = [
        'judul'     => 'WA Blast System',
        'deskripsi' => 'Aplikasi otomasi pesan WhatsApp menggunakan Flask.',
    ];
    $this->db->table('projects')->insert($project);
}
}
