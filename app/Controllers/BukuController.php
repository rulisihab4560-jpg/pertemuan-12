<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BukuModel;

class BukuController
{
    private BukuModel $model;

    public function __construct()
    {
        $this->model = new BukuModel();
    }

    public function index(): void
    {
        $daftarBuku = $this->model->semua();
        $this->render('buku/index', ['daftarBuku' => $daftarBuku]);
    }

    public function create(): void
    {
        $this->render('buku/create');
    }

    public function store(): void
    {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $penulis = trim((string) ($_POST['penulis'] ?? ''));
        $tahun = (int) ($_POST['tahun'] ?? 0);

        if ($judul !== '' && $penulis !== '' && $tahun > 0) {
            $this->model->tambah($judul, $penulis, $tahun);
        }

        header('Location: /buku');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $buku = $this->model->cari($id);

        if ($buku === null) {
            header('Location: /buku');
            exit;
        }

        $this->render('buku/edit', ['buku' => $buku]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $penulis = trim((string) ($_POST['penulis'] ?? ''));
        $tahun = (int) ($_POST['tahun'] ?? 0);

        if ($id > 0 && $judul !== '' && $penulis !== '' && $tahun > 0) {
            $this->model->ubah($id, $judul, $penulis, $tahun);
        }

        header('Location: /buku');
        exit;
    }

    public function destroy(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->model->hapus($id);
        }

        header('Location: /buku');
        exit;
    }

    /** @param array<string, mixed> $params */
    private function render(string $view, array $params = []): void
    {
        extract($params, EXTR_SKIP);
        require __DIR__ . '/../Views/' . $view . '.php';
    }
}
