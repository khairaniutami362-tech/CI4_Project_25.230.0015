<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'Dashboard',
            'activeMenu' => 'dashboard',
            'nama'       => 'Khairani Utami',
            'nim'        => '25.230.0015',
        ];

        return view('dashboard', $data);
    }

    public function profil(): string
    {
        $data = [
            'title'      => 'Profil Mahasiswa',
            'activeMenu' => 'profil',
            'mahasiswa'  => [
                'nama'     => 'Khairani Utami',
                'nim'      => '25.230.0015',
                'kelas'    => '3P51',
                'semester' => '3 (Ganjil)',
                'prodi'    => 'Sistem Informasi',
                'kampus'   => 'Institut Widya Pratama',
                'matkul'   => 'Pemrograman Web 2',
                'status'   => 'Aktif',
            ],
        ];

        return view('profil', $data);
    }
}