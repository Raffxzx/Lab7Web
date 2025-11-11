# Praktikum 7: PHP Dasar

Mata Kuliah: Pemrograman Web
Nama    : M. Rafi Al Hakim
NIM     : (312410403)
Kelas   : TI.24.A. 3

# Tujuan Praktikum

Mahasiswa mampu memahami konsep dasar Server Side Scripting menggunakan PHP.
Mahasiswa memahami variabel dan tipe data pada PHP.
Mahasiswa memahami konsep struktur kondisi dan perulangan.
Mahasiswa mampu membuat program PHP sederhana yang dijalankan di server lokal.

# Langkah-langkah Praktikum
1. Persiapan Lingkungan

-Install XAMPP dari https://www.apachefriends.org
-Jalankan Apache dan MySQL dari XAMPP Control Panel
-Buka browser dan akses http://localhost untuk memastikan server aktif
-Buat folder baru htdocts

2. Membuat File PHP Dasar

Buat file baru bernama php_dasar.php dan simpan di folder lab7_php_dasar.
Isi file berdasarkan contoh dari modul Praktikum 7, disatukan menjadi satu program utuh :

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Dasar</title>
</head>
<body>

<h1>Belajar PHP Dasar</h1>

<?php 
    echo "Hello World"; 
?>

<hr>

<?php 
$nim = "0411500400"; 
$nama = 'Abdullah'; 
echo "NIM : " . $nim . "<br>"; 
echo "Nama : $nama"; 
?>

<hr>

<?php 
if (isset($_GET['nama'])) {
    echo 'Selamat Datang ' . $_GET['nama']; 
} 
?>

<hr>

<h2>Form Input</h2> 
<form method="post"> 
    <label>Nama: </label> 
    <input type="text" name="nama"> 
    <input type="submit" value="Kirim"> 
</form> 
<?php 
if (isset($_POST['nama'])) {
    echo 'Selamat Datang ' . $_POST['nama']; 
}
?> 

<hr>

<?php 
$gaji = 1000000; 
$pajak = 0.1; 
$thp = $gaji - ($gaji*$pajak); 
echo "Gaji sebelum pajak = Rp. $gaji <br>"; 
echo "Gaji yang dibawa pulang = Rp. $thp"; 
?>

<hr>

<?php 
$nama_hari = date("l"); 
if ($nama_hari == "Sunday") { 
    echo "Minggu"; 
} elseif ($nama_hari == "Monday") { 
    echo "Senin"; 
} else { 
    echo "Selasa"; 
} 
?>

<hr>

<?php 
$nama_hari = date("l"); 
switch ($nama_hari) { 
    case "Sunday": 
        echo "Minggu"; 
        break; 
    case "Monday": 
        echo "Senin"; 
        break; 
    case "Tuesday": 
        echo "Selasa"; 
        break; 
    default: 
        echo "Sabtu"; 
} 
?>

<hr>

<?php 
echo "Perulangan 1 sampai 10 <br />"; 
for ($i=1; $i<=10; $i++) { 
    echo "Perulangan ke: " . $i . '<br />'; 
} 

echo "Perulangan Menurun dari 10 ke 1 <br />"; 
for ($i=10; $i>=1; $i--) { 
    echo "Perulangan ke: " . $i . '<br />'; 
} 
?>

<hr>

<?php 
echo "Perulangan 1 sampai 10 <br />"; 
$i=1; 
while ($i<=10) { 
    echo "Perulangan ke: " . $i . '<br />'; 
    $i++; 
} 
?>

<hr>

<?php 
echo "Perulangan 1 sampai 10 <br />"; 
$i=1; 
do { 
    echo "Perulangan ke: " . $i . '<br />'; 
    $i++; 
} while ($i<=10); 
?> 

</body>
</html>

3. Cara Menjalankan

-Jalankan Apache di XAMPP Control Panel
Buka browser dan ketik alamat:
http://localhost/lab7_php_dasar/php_dasar.php
-Untuk bagian $_GET, tambahkan di URL:
http://localhost/lab7_php_dasar/php_dasar.php?nama=Rafi
Isi form input di halaman untuk mencoba metode POST.

# Tampilan Program
Berikut output dari masing masing file di atas :
1. Form_Input.png
2. PHP_Dasar.png
3. Tugas_PHP_Dasar

4. Kesimpulan

-PHP merupakan bahasa server-side scripting yang dijalankan di server, bukan di browser.
-Variabel PHP diawali dengan tanda $ dan bersifat case-sensitive.
-PHP mendukung berbagai struktur logika seperti if, switch, dan perulangan (for, while, do-while).
-Metode $_GET dan $_POST digunakan untuk mengambil data dari URL dan form input.
-Melalui XAMPP, PHP dapat dijalankan secara lokal menggunakan http://localhost/.