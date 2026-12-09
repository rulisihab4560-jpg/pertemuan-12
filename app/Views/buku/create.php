<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku - MVC</title>
</head>
<body>
    <h1>Tambah Buku</h1>
    <form method="POST" action="/buku/store">
        <p>
            <label>Judul:</label><br>
            <input type="text" name="judul" required>
        </p>
        <p>
            <label>Penulis:</label><br>
            <input type="text" name="penulis" required>
        </p>
        <p>
            <label>Tahun:</label><br>
            <input type="number" name="tahun" required>
        </p>
        <button type="submit">Simpan</button>
        <a href="/buku">Batal</a>
    </form>
</body>
</html>
