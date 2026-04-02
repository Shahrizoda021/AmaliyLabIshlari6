<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "logistics_transport_db";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Ulanishda xato: " . $conn->connect_error);
}
?>
