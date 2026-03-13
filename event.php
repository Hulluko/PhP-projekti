<?php
include 'config.php';

$id = $_SESSION['user']['id'];

$conn->query("UPDATE users SET registered_event=1 WHERE id=$id");

// päivitä session tieto
$_SESSION['user']['registered_event'] = 1;

header("Location: index.php#profiili");
?>