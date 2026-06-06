<?php
require 'config.php';

$active = $conn->query("
SELECT f.imie_nazwisko,r.nazwa,r.rejestracja
FROM radiowozy r
JOIN funkcjonariusze f ON r.funkcjonariusz_id=f.id
WHERE r.status='aktywny'
");

$archive = $conn->query("SELECT * FROM archiwum");
$officers = $conn->query("SELECT DISTINCT imie_nazwisko FROM funkcjonariusze");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Ewidencja Radiowozów</title>

<style>
body{font-family:Arial;background:#f4f6f9;padding:30px}
.card{background:#fff;padding:20px;margin:15px;border-radius:10px}
input,button{padding:10px;margin:5px}
button{background:#1f4e79;color:white;border:0;cursor:pointer}
.danger{background:#b22222}
table{width:100%;border-collapse:collapse}
td,th{border-bottom:1px solid #ddd;padding:8px}
</style>
</head>

<body>

<div class="card">
<h1>Ewidencja Radiowozów</h1>
</div>

<div class="card">
<h2>Dodaj radiowóz</h2>

<form action="save.php" method="POST">
<input name="officer" list="list" placeholder="Funkcjonariusz" required>
<datalist id="list">
<?php while($o=$officers->fetch_assoc()): ?>
<option value="<?=$o['imie_nazwisko']?>">
<?php endwhile; ?>
</datalist>

<input name="vehicle" placeholder="Radiowóz" required>
<input name="plate" placeholder="Rejestracja" required>

<button>Dodaj</button>
</form>
</div>

<div class="card">
<h2>Aktywne</h2>
<table>
<?php while($r=$active->fetch_assoc()): ?>
<tr>
<td><?=$r['imie_nazwisko']?></td>
<td><?=$r['nazwa']?></td>
<td><?=$r['rejestracja']?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<div class="card">
<h2>Zwolnij funkcjonariusza</h2>

<form action="release.php" method="POST">
<input name="officer" placeholder="Imię i nazwisko">
<button class="danger">Zwolnij</button>
</form>
</div>

<div class="card">
<h2>Archiwum</h2>

<table>
<?php while($a=$archive->fetch_assoc()): ?>
<tr>
<td><?=$a['funkcjonariusz']?></td>
<td><?=$a['data_zwolnienia']?></td>
<td><?=$a['historia']?></td>
</tr>
<?php endwhile; ?>
</table>

</div>

</body>
</html>