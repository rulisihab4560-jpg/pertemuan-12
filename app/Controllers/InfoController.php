<?php

declare(strict_types=1);

namespace App\Controllers;

class InfoController
{
    public function tentang(): void
    {
        $mahasiswa = [
            'nama' => 'Ruli Sihab',
            'nim' => '24.24.032834',
            'prodi' => 'Pendidikan Teknologi Informasi',
            'fakultas' => 'Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi',
            'universitas' => 'Universitas Muhammadiyah Palangkaraya',
        ];

        echo '<h1>Tentang Aplikasi MVC</h1>';
        echo '<p>Nama: ' . htmlspecialchars($mahasiswa['nama'], ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p>NIM: ' . htmlspecialchars($mahasiswa['nim'], ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p>Prodi: ' . htmlspecialchars($mahasiswa['prodi'], ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p><a href="/buku">Kembali ke Daftar Buku</a></p>';
    }
}
