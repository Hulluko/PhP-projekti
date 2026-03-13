<?php
include 'config.php';

$email = $_POST['email'];
$password = md5($_POST['password']);

$result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if($result->num_rows == 1){
    $_SESSION['user'] = $result->fetch_assoc();
    header("Location: index.php#profiili");
}else{
    echo "Virheellinen kirjautuminen";
}
?>