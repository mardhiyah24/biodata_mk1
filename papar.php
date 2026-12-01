<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Paparan Biodata Pelajar</title>
</head>
<body>
    <h2>Maklumat Biodata Pelajar</h2>

    <?php if (isset($_SESSION['nama'])): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Nama Penuh</th>
                <td><?php echo htmlspecialchars($_SESSION['nama']); ?></td>
            </tr>
            <tr>
                <th>No. Matrik</th>
                <td><?php echo htmlspecialchars($_SESSION['no_matrik']); ?></td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td><?php echo htmlspecialchars($_SESSION['kelas']); ?></td>
            </tr>
            <tr>
                <th>No. Telefon</th>
                <td><?php echo htmlspecialchars($_SESSION['no_tel']); ?></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td><?php echo nl2br(htmlspecialchars($_SESSION['alamat'])); ?></td>
            </tr>
        </table>
    <?php else: ?>
        <p>Tiada data biodata dijumpai. Sila isi borang terlebih dahulu.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Kembali ke Borang</a>
</body>
</html>