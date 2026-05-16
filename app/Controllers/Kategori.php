<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    private KategoriModel $kategoriModel;
    private BukuModel $bukuModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
        $this->bukuModel = new BukuModel();
    }

    public function index(): string
    {
        return view('kategori/index', [
            'title' => 'Daftar Kategori',
            'kategori' => $this->kategoriModel->getKategoriWithBookCount(),
            'total' => $this->kategoriModel->countAll(),
        ]);
    }

    public function tambah(): string
    {
        return view('kategori/form', [
            'title' => 'Tambah Kategori',
            'kategori' => null,
        ]);
    }

    public function simpan()
    {
        $rules = [
            'nama' => [
                'label' => 'Nama Kategori',
                'rules' => 'required|is_unique[kategori.nama]',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'is_unique' => 'Nama kategori "{value}" sudah digunakan.',
                ],
            ],
            'deskripsi' => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama' => trim($this->request->getPost('nama')),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];

        $this->kategoriModel->insert($data);
        session()->setFlashdata('sukses', "Kategori '{$data['nama']}' berhasil ditambahkan.");

        return redirect()->to('/kategori');
    }

    public function edit(int $id): string
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan');
        }

        return view('kategori/form', [
            'title' => 'Edit Kategori: ' . $kategori['nama'],
            'kategori' => $kategori,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'nama' => [
                'label' => 'Nama Kategori',
                'rules' => "required|is_unique[kategori.nama,id,{$id}]",
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'is_unique' => 'Nama kategori "{value}" sudah digunakan.',
                ],
            ],
            'deskripsi' => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama' => trim($this->request->getPost('nama')),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];

        $this->kategoriModel->update($id, $data);
        session()->setFlashdata('sukses', "Kategori '{$data['nama']}' berhasil diperbarui.");

        return redirect()->to('/kategori');
    }

    public function hapus(int $id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            session()->setFlashdata('error', 'Kategori tidak ditemukan.');
            return redirect()->to('/kategori');
        }

        $jumlahBuku = $this->bukuModel->where('kategori_id', $id)->countAllResults();
        if ($jumlahBuku > 0) {
            session()->setFlashdata('error', "Kategori '{$kategori['nama']}' tidak dapat dihapus karena masih digunakan oleh {$jumlahBuku} buku.");
            return redirect()->to('/kategori');
        }

        $this->kategoriModel->delete($id);
        session()->setFlashdata('sukses', "Kategori '{$kategori['nama']}' berhasil dihapus.");

        return redirect()->to('/kategori');
    }
}
