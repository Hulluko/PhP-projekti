<?php
include 'config.php';

if($_SESSION['user']['role']!="admin"){
    die("Ei oikeuksia");
}

$result = $conn->query("SELECT * FROM users");

while($row = $result->fetch_assoc()){
    if($row['role'] != "admin"){
        echo $row['name']." - ".$row['email'];
        echo " <a href='delete.php?id=".$row['id']."'>Poista</a><br>";
    }
}
?>