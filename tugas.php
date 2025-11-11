<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tugas PHP Dasar</title>
</head>
<body>
<h2>Form Data Diri</h2>
<form method="post">
    Nama: <input type="text" name="nama" required><br><br>
    Tanggal Lahir: <input type="date" name="tgl_lahir" required><br><br>
    Pekerjaan:
    <select name="pekerjaan" required>
        <option value="Programmer">Programmer</option>
        <option value="Desainer">Desainer</option>
        <option value="Guru">Guru</option>
        <option value="Dokter">Dokter</option>
    </select><br><br>
    <input type="submit" value="Kirim">
</form>
<hr>

<?php
if (isset($_POST['nama'])) {
    $nama = $_POST['nama'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $pekerjaan = $_POST['pekerjaan'];

    // Hitung umur
    $lahir = new DateTime($tgl_lahir);
    $hari_ini = new DateTime();
    $umur = $hari_ini->diff($lahir)->y;

    // Tentukan gaji berdasarkan pekerjaan
    switch ($pekerjaan) {
        case "Programmer":
            $gaji = 8000000;
            break;
        case "Desainer":
            $gaji = 7000000;
            break;
        case "Guru":
            $gaji = 5000000;
            break;
        case "Dokter":
            $gaji = 10000000;
            break;
        default:
            $gaji = 0;
            break;
    }

    // Output
    echo "<h3>Hasil:</h3>";
    echo "Nama: $nama <br>";
    echo "Tanggal Lahir: $tgl_lahir <br>";
    echo "Umur: $umur tahun <br>";
    echo "Pekerjaan: $pekerjaan <br>";
    echo "Gaji: Rp " . number_format($gaji, 0, ',', '.');
}
?>
</body>
</html>
