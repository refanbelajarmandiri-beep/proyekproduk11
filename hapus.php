
<?php

require 'koneksi.php';


// Ambil ID barang dari URL
$id = (int)$_GET['id'];


// Hapus barang berdasarkan ID
mysqli_query(
    $conn,
    "DELETE FROM barang WHERE id = $id"
);


// Kembali ke halaman inventory
header("Location: index.php");

exit;

?>

