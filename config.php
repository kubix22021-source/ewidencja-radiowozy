<?php
$conn = new mysqli("localhost","root","","ewidencje");

if($conn->connect_error){
    die("Błąd bazy: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");