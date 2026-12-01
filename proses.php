<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['nama'] = $_POST['nama'];
    $_SESSION['no_matrik'] = $_POST['no_matrik'];
    $_SESSION['kelas'] = $_POST['kelas'];
    $_SESSION['no_tel'] = $_POST['no_tel'];
    $_SESSION['alamat'] = $_POST['alamat'];

    // Alihkan pengguna ke halaman papar.php
    header("Location: papar.php");
    exit();
} else {
    // Jika diakses terus tanpa mengisi borang, kembali ke index.php
    header("Location: index.php");
    exit();
}
?>