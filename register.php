<?php
include 'config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = md5($_POST['password']);

// Tarkista, onko käyttäjä jo olemassa
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
if($result->num_rows > 0){
    echo "Käyttäjä on jo olemassa!";
    exit;
}

$conn->query("INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','user')");

header("Location: index.php#kirjautuminen");
?>