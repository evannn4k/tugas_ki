<?php

$serverAddress = "localhost";
$username = "root";
$password = "";
$dbName = "ki_evan";

try{
    $db = new PDO("mysql:host={$serverAddress};dbname={$dbName}", $username, $password);
} catch (\Exception $error) {
    die("Database gagal terkoneksi, karena error ini " .$error->getMessage());
}