<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Biodata Pelajar</title>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>
    <form action="proses.php" method="POST">
        <label>Nama Penuh:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>No. Matrik:</label><br>
        <input type="text" name="no_matrik" required><br><br>

        <label>Kelas:</label><br>
        <input type="text" name="kelas" required><br><br>

        <label>No. Telefon:</label><br>
        <input type="text" name="no_tel" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" rows="3" required></textarea><br><br>

        <button type="submit" name="hantar">Simpan Biodata</button>
    </form>
</body>
</html>