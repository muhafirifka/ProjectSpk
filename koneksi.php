<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("127.0.0.1","root","");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS spk");
mysqli_select_db($conn,"spk");

mysqli_query($conn,"CREATE TABLE IF NOT EXISTS alternatif(
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(100),
c1 INT,
c2 INT,
c3 INT,
c4 INT
)");
?>