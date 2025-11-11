<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Latihan Form Input</title>
</head>
<body>
<h2>Form Input</h2>

<form method="post">
    <label>Nama: </label>
    <input type="text" name="nama" required>
    <input type="submit" value="Kirim">
</form>

<?php
if (isset($_POST['nama'])) {
    echo "<h3>Output:</h3>";
    echo "Selamat Datang, " . $_POST['nama'];
}
?>
</body>
</html>
