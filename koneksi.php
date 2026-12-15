<?php
date_default_timezone_set('Asia/Jakarta');

$HOST = "localhost";
$USER = "root";
$PASSWORD = "";
$DATABASE = "kostin_db";

$conn = new mysqli($HOST, $USER, $PASSWORD, $DATABASE);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>