<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected BukuModel $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    public function index(): string
    {
        return view('buku/index', [
            'title'      => 'Daftar Buku',
            'buku_list'  => $this->bukuModel->findAll(),
        ]);
    }

    public function tambah(): string
    {
        return view('buku/form', [
            'title' => 'Tambah Buku Baru',
        ]);
    }

    public function simpan()
    {
        $data = [
            'judul'        => $this->request->getPost('judul'),
            'penulis'      => $this->request->getPost('penulis'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        ];

        if (!$this->bukuModel->insert($data)) {
            return view('buku/form', [
                'title'  => 'Tambah Buku Baru',
                'errors' => $this->bukuModel->errors(),
            ]);
        }

        return redirect()->to(base_url('buku'))
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(int $id): string
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to(base_url('buku'))
                ->with('error', 'Buku tidak ditemukan.');
        }

        return view('buku/form', [
            'title' => 'Edit Data Buku',
            'buku'  => $buku,
        ]);
    }

    public function update(int $id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to(base_url('buku'))
                ->with('error', 'Buku tidak ditemukan.');
        }

        $data = [
            'judul'        => $this->request->getPost('judul'),
            'penulis'      => $this->request->getPost('penulis'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        ];

        if (!$this->bukuModel->update($id, $data)) {
            return view('buku/form', [
                'title'  => 'Edit Data Buku',
                'buku'   => array_merge($buku, $data),
                'errors' => $this->bukuModel->errors(),
            ]);
        }

        return redirect()->to(base_url('buku'))
            ->with('success', 'Data buku berhasil diperbarui!');
    }

    public function hapus(int $id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to(base_url('buku'))
                ->with('error', 'Buku tidak ditemukan.');
        }

        $this->bukuModel->delete($id);

        return redirect()->to(base_url('buku'))
            ->with('success', 'Buku berhasil dihapus.');
    }
}
