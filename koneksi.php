<?php

$host = 'localhost';
$user = 'root'; 
$password = '';
$db   = 'crud_51423014';

$kon = mysqli_connect($host, $user, $password, $db);
if (!$kon) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
