<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$db = "musmar";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Tietokantayhteys epäonnistui: " . $conn->connect_error);
}
?>