<?php

declare(strict_types=1);

/** @var array<int, array{id: int, judul: string, penulis: string, tahun: int}> $daftarBuku */
$h = static fn(string $val): string => htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku - MVC</title>
</head>
<body>
    <h1>Daftar Buku (Pola MVC)</h1>
    <p>
        <a href="/buku/create">+ Tambah Buku</a> |
        <a href="/tentang">Tentang</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarBuku as $buku): ?>
                <tr>
                    <td><?= $h((string) $buku['id']) ?></td>
                    <td><?= $h($buku['judul']) ?></td>
                    <td><?= $h($buku['penulis']) ?></td>
                    <td><?= $h((string) $buku['tahun']) ?></td>
                    <td>
                        <a href="/buku/edit?id=<?= $h((string) $buku['id']) ?>">Ubah</a>
                        <form method="POST" action="/buku/delete" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $h((string) $buku['id']) ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
