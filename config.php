<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "choco_luxe";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
    die("Connection failed");
}

echo "Connected successfully";

?>