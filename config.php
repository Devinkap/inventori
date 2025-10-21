<?php

//host
$databaseHost = 'localhost';
//nama database
$databaseName = 'simrs';
//username
$databaseUsername = 'root';
//passsword mysql
$databasePassword = '';

$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

//cek koneksi
if (!$mysqli) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>