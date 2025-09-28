<?php
$servername = "localhost"; 
$username = "root";
$password = "";
$dbname = "commerce";

$conn = mysqli_connect($servername, $username, $password, $dbname); 

if ($conn) {
    echo "Connected";
} else {
    echo "Not connected";
}
?>
