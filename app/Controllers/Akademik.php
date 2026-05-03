<?php

namespace App\Controllers;

class Akademik extends BaseController
{
    /**
     * Menampilkan judul 'Sistem Informasi Akademik' dan nama mahasiswa
     */
    public function index(): string
    {
        $data = [
            'title' => 'Sistem Informasi Akademik',
            'nama_mahasiswa' => 'Satriyo Kinayung'
        ];
        return view('akademik/index', $data);
    }

    /**
     * Menampilkan daftar 5 mata kuliah yang diambil semester ini dalam format list HTML
     */
    public function matkul(): string
    {
        $data = [
            'title' => 'Daftar Mata Kuliah',
            'mata_kuliah' => [
                'Algoritma dan Pemrograman',
                'Basis Data',
                'Jaringan Komputer',
                'Sistem Operasi',
                'Pemrograman Web'
            ]
        ];
        return view('akademik/matkul', $data);
    }

    /**
     * Menerima parameter NIM dan menampilkan pesan 'Nilai mahasiswa dengan NIM: [nim]'
     */
    public function nilai($nim): string
    {
        $data = [
            'title' => 'Nilai Mahasiswa',
            'nim' => $nim,
            'pesan' => 'Nilai mahasiswa dengan NIM: ' . $nim
        ];
        return view('akademik/nilai', $data);
    }
}
