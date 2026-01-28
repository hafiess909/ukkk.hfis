<?php

 
$nama = $_POST['nama'];

$password = $_POST['password'];

 
$koneksi = mysqli_connect("localhost", "root", "", "2026_ujikom_12rpl1_hafis");

mysqli_query( $koneksi, "INSERT INTO `admin`(`nama`, `password`) 
VALUES ('$nama','$password')");


echo "Data Berhasil Disimpan";

?>