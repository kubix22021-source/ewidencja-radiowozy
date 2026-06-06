<?php
require 'config.php';

$officer = $_POST['officer'];
$vehicle = $_POST['vehicle'];
$plate = $_POST['plate'];

/* funkcjonariusz */
$stmt = $conn->prepare("SELECT id FROM funkcjonariusze WHERE imie_nazwisko=?");
$stmt->bind_param("s",$officer);
$stmt->execute();
$res = $stmt->get_result();

if($row = $res->fetch_assoc()){
    $id = $row['id'];
}else{
    $stmt = $conn->prepare("INSERT INTO funkcjonariusze(imie_nazwisko) VALUES(?)");
    $stmt->bind_param("s",$officer);
    $stmt->execute();
    $id = $conn->insert_id;
}

/* radiowóz */
$stmt = $conn->prepare("
INSERT INTO radiowozy(funkcjonariusz_id,nazwa,rejestracja)
VALUES(?,?,?)
");

$stmt->bind_param("iss",$id,$vehicle,$plate);
$stmt->execute();

header("Location: index.php");
exit;