<?php
include 'config.php';

$id = $_SESSION['user']['id'];

$conn->query("UPDATE users SET registered_event=0 WHERE id=$id");

// päivitä session tieto
$_SESSION['user']['registered_event'] = 0;

header("Location: index.php#profiili");
?>