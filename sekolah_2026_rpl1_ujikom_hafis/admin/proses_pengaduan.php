<?php

 
$nama = $_POST['nama'];

$fasilitas = $_POST['fasilitas'];

$lokasi = $_POST['lokasi'];

$jenis = $_POST['jenis'];

$keterangan = $_POST['keterangan'];
 
$koneksi = mysqli_connect("localhost", "root", "", "2026_ujikom_12rpl1_hafis");

mysqli_query( $koneksi, "INSERT INTO `inputaspirasi`(`Nama Pengaju`, `fasilitas`, `Lokasi`, `Kategori`, `Keterangan`) 
VALUES ('$nama','$fasilitas','$lokasi','$jenis','$keterangan')");

echo "Data Berhasil Disimpan";

?>