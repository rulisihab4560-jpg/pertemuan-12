<?php

declare(strict_types=1);

/** @var array{id: int, judul: string, penulis: string, tahun: int} $buku */
$h = static fn(string $val): string => htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Buku - MVC</title>
</head>
<body>
    <h1>Ubah Buku</h1>
    <form method="POST" action="/buku/update">
        <input type="hidden" name="id" value="<?= $h((string) $buku['id']) ?>">
        <p>
            <label>Judul:</label><br>
            <input type="text" name="judul" value="<?= $h($buku['judul']) ?>" required>
        </p>
        <p>
            <label>Penulis:</label><br>
            <input type="text" name="penulis" value="<?= $h($buku['penulis']) ?>" required>
        </p>
        <p>
            <label>Tahun:</label><br>
            <input type="number" name="tahun" value="<?= $h((string) $buku['tahun']) ?>" required>
        </p>
        <button type="submit">Perbarui</button>
        <a href="/buku">Batal</a>
    </form>
</body>
</html>
