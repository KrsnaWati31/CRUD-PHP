<?php
$db = mysqli_connect('localhost', 'root', '', 'crud');

if (!$db) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
?>