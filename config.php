<!-- mysqli_connect -->

<?php

$servername = "localhost";
$database = "sekolah";
$username = "root";
$password = "";

$connect = mysqli_connect($servername, $username, $password, $database);

if(!$connect){
    die("Connection failed" .mysqli_connect_errno());
}

echo "Data Base Terkoneksi ";
mysqli_close($connect);

