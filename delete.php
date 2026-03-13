<?php
include 'config.php';

$id = $_GET['id'];

$conn->query("DELETE FROM users WHERE id=$id");

// jos olet admin, palaa profiilisivulle admin-hallintaan
header("Location: index.php#profiili");
?>