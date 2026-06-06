<?php
require 'config.php';

$officer = $_POST['officer'];

/* pobierz auta */
$q = $conn->prepare("
SELECT nazwa,rejestracja
FROM radiowozy r
JOIN funkcjonariusze f ON r.funkcjonariusz_id=f.id
WHERE f.imie_nazwisko=? AND r.status='aktywny'
");

$q->bind_param("s",$officer);
$q->execute();
$res = $q->get_result();

$list = [];
while($r = $res->fetch_assoc()){
    $list[] = $r['nazwa']." (".$r['rejestracja'].")";
}

$history = implode(", ",$list);

/* archiwum */
$stmt = $conn->prepare("
INSERT INTO archiwum(funkcjonariusz,data_zwolnienia,historia)
VALUES(?,NOW(),?)
");

$stmt->bind_param("ss",$officer,$history);
$stmt->execute();

/* update status */
$conn->query("
UPDATE radiowozy r
JOIN funkcjonariusze f ON r.funkcjonariusz_id=f.id
SET r.status='zwolniony'
WHERE f.imie_nazwisko='$officer'
");

header("Location: index.php");
exit;