<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Profil extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Profil Mahasiswa',
            'nama_lengkap' => 'Satriyo Kinayung',
            'npm' => '2310010617',
            'angkatan' => '2023',
            'ipk' => '3.75',
            'matkul' => [
                'Algoritma dan Pemrograman',
                'Basis Data',
                'Jaringan Komputer',
                'Sistem Operasi',
                'Pemrograman Web'
            ],
        ];
        return view('akademik/profil', $data);
    }
}
