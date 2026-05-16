<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Galeri extends BaseController
{
    public function index()
    {
        $kategoriRequest = $this->request->getGet('kategori') ?? 'Semua';

        $galeriData = [
            [
                'judul' => 'Pemandangan Gunung',
                'url_gambar' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Puncak gunung yang diselimuti kabut pagi terlihat menawan dan memberi kesan damai bagi siapa saja yang menyaksikannya.',
                'kategori' => 'Alam',
            ],
            [
                'judul' => 'Hutan Tropis',
                'url_gambar' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Hutan tropis dengan dedaunan hijau lebat dan cahaya matahari yang menembus antar batang pohon.',
                'kategori' => 'Alam',
            ],
            [
                'judul' => 'Suasana Kota',
                'url_gambar' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Gedung-gedung pencakar langit dan jalanan ramai yang memotret dinamika kehidupan metropolitan.',
                'kategori' => 'Kota',
            ],
            [
                'judul' => 'Senja di Pantai',
                'url_gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Langit oranye saat matahari terbenam di tepi pantai, menghadirkan momen tenang yang memikat.',
                'kategori' => 'Alam',
            ],
            [
                'judul' => 'Pasar Tradisional',
                'url_gambar' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Kehidupan sehari-hari masyarakat di pasar tradisional dengan beragam warna dan aktivitas.',
                'kategori' => 'Orang',
            ],
            [
                'judul' => 'Transportasi Kota',
                'url_gambar' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Jalan raya dengan kendaraan berlalu lalang yang menunjukkan denyut nadi urban modern.',
                'kategori' => 'Teknologi',
            ],
        ];

        if ($kategoriRequest !== 'Semua') {
            $galeriData = array_filter($galeriData, function ($item) use ($kategoriRequest) {
                return $item['kategori'] === $kategoriRequest;
            });
        }

        $data = [
            'title' => 'Galeri Foto',
            'galeri' => array_values($galeriData),
            'kategori' => ['Semua', 'Alam', 'Kota', 'Orang', 'Teknologi'],
            'current_kategori' => $kategoriRequest,
            'deskripsi' => 'Galeri foto yang menampilkan berbagai keindahan alam dan kehidupan sehari-hari.'
        ];
        return view('galeri/index', $data);
    }
}
