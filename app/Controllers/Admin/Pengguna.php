<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        return view('admin/pengguna', [
            'title' => 'Manajemen Pengguna',
            'breadcrumb' => [
                ['label' => 'Admin', 'url' => base_url('admin')],
                ['label' => 'Pengguna', 'url' => base_url('admin/pengguna')],
            ],
            'users' => $this->userModel->getDaftarUser(),
            'currentUserId' => session()->get('user_id'),
            'roles' => ['admin', 'petugas', 'anggota'],
        ]);
    }

    public function toggleAktif(int $id = null)
    {
        if (!$id) {
            return redirect()->to('/admin/pengguna');
        }

        if ($id === session()->get('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            return redirect()->to('/admin/pengguna');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
            return redirect()->to('/admin/pengguna');
        }

        $this->userModel->update($id, ['aktif' => $user['aktif'] ? 0 : 1]);

        $status = $user['aktif'] ? 'dinonaktifkan' : 'diaktifkan';
        session()->setFlashdata('sukses', "Akun pengguna berhasil {$status}.");
        return redirect()->to('/admin/pengguna');
    }

    public function ubahRole(int $id = null)
    {
        if (!$id) {
            return redirect()->to('/admin/pengguna');
        }

        if ($id === session()->get('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
            return redirect()->to('/admin/pengguna');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'Pengguna tidak ditemukan.');
            return redirect()->to('/admin/pengguna');
        }

        $role = $this->request->getPost('role');
        $allowedRoles = ['admin', 'petugas', 'anggota'];
        if (!in_array($role, $allowedRoles, true)) {
            session()->setFlashdata('error', 'Role yang dipilih tidak valid.');
            return redirect()->to('/admin/pengguna');
        }

        $this->userModel->update($id, ['role' => $role]);
        session()->setFlashdata('sukses', 'Role pengguna berhasil diperbarui.');
        return redirect()->to('/admin/pengguna');
    }
}
