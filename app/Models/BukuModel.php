<?php

declare(strict_types=1);

namespace App\Models;

class BukuModel
{
    /** @var array<int, array{id: int, judul: string, penulis: string, tahun: int}> */
    private array $data;

    public function __construct()
    {
        if (!isset($_SESSION['buku_mvc'])) {
            $_SESSION['buku_mvc'] = [
                1 => ['id' => 1, 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
                2 => ['id' => 2, 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'tahun' => 1980],
            ];
        }

        $this->data = &$_SESSION['buku_mvc'];
    }

    /** @return array<int, array{id: int, judul: string, penulis: string, tahun: int}> */
    public function semua(): array
    {
        return array_values($this->data);
    }

    /** @return array{id: int, judul: string, penulis: string, tahun: int}|null */
    public function cari(int $id): ?array
    {
        return $this->data[$id] ?? null;
    }

    public function tambah(string $judul, string $penulis, int $tahun): void
    {
        $nextId = $this->data === [] ? 1 : (max(array_keys($this->data)) + 1);
        $this->data[$nextId] = [
            'id' => $nextId,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ];
    }

    public function ubah(int $id, string $judul, string $penulis, int $tahun): void
    {
        if (!isset($this->data[$id])) {
            return;
        }

        $this->data[$id] = [
            'id' => $id,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ];
    }

    public function hapus(int $id): void
    {
        unset($this->data[$id]);
    }
}
