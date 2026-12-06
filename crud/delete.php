<?php
require_once __DIR__ . "/../controller/buku.php";

$buku = new Buku();

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $buku->deleteBuku($id);
    echo "<script>
        alert('Data buku berhasil dihapus dari perpustakaan!');
        window.location.href='../index.php';
    </script>";
} else {
    echo "<script>
        alert('ID buku tidak ditemukan!');
        window.location.href='../index.php';
    </script>";
}
?>