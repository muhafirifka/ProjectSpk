<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ================= KONEKSI =================

$conn = mysqli_connect("localhost","root","");

if(!$conn){
    die("Koneksi gagal");
}

// ================= DATABASE =================

mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS spk");

mysqli_select_db($conn,"spk");

// ================= TABEL =================

mysqli_query($conn,"CREATE TABLE IF NOT EXISTS alternatif(
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(200),
lokasi VARCHAR(200),
c1 INT,
c2 INT,
c3 INT,
c4 INT
)");

// ================= DATA OTOMATIS =================

$cek = mysqli_query($conn,"SELECT COUNT(*) as total FROM alternatif");

$row = mysqli_fetch_assoc($cek);

if($row['total']==0){

mysqli_query($conn,"INSERT INTO alternatif (nama,lokasi,c1,c2,c3,c4) VALUES

('Proyektor','Kelas XI RPL 1',4,4,4,4),
('Proyektor','Kelas XI RPL 2',4,4,4,4),

('Papan Tulis','Kelas XI RPL 1',2,4,3,4),
('Papan Tulis','Kelas XI RPL 2',4,4,3,4),

('Kipas Angin','Kelas XI RPL 1',2,4,3,3),
('Kipas Angin','Kelas XI RPL 2',2,4,3,3),

('TV Pembelajaran','Lab Komputer 1',4,4,4,4),
('TV Pembelajaran','Lab Komputer 2',4,4,4,4),

('Meja dan Bangku','Lab Komputer 1',2,3,3,3),
('Meja dan Bangku','Lab Komputer 2',2,3,3,3),

('AC','Lab Komputer 1',2,3,3,4),
('AC','Lab Komputer 2',2,3,3,4)

");

}

// ================= SIMPAN DATA =================

if(isset($_POST['simpan'])){

$nama = $_POST['nama'];
$lokasi = $_POST['lokasi'];

$c1 = $_POST['c1'];
$c2 = $_POST['c2'];
$c3 = $_POST['c3'];
$c4 = $_POST['c4'];

mysqli_query($conn,"INSERT INTO alternatif
(nama,lokasi,c1,c2,c3,c4)

VALUES

('$nama','$lokasi','$c1','$c2','$c3','$c4')

");

header("Location:index.php");
exit;

}

// ================= AMBIL DATA =================

$q = mysqli_query($conn,"SELECT * FROM alternatif");

$data = [];
$nama_arr = [];

while($d = mysqli_fetch_assoc($q)){

$nama_arr[] = $d['nama']." - ".$d['lokasi'];

$data[] = [

(float)$d['c1'],
(float)$d['c2'],
(float)$d['c3'],
(float)$d['c4']

];

}

// ================= TOPSIS =================

$hasil = [];

if(!empty($data)){

$bobot = [4,3,3,5];

// NORMALISASI

for($j=0;$j<4;$j++){

$sum = 0;

for($i=0;$i<count($data);$i++){

$sum += pow($data[$i][$j],2);

}

$pembagi[$j] = sqrt($sum);

}

// TERBOBOT

for($i=0;$i<count($data);$i++){

for($j=0;$j<4;$j++){

$normal[$i][$j] = $data[$i][$j] / ($pembagi[$j] ?: 1);

$terbobot[$i][$j] = $normal[$i][$j] * $bobot[$j];

}

}

// SOLUSI IDEAL

for($j=0;$j<4;$j++){

$col = array_column($terbobot,$j);

$ideal_pos[$j] = max($col);

$ideal_neg[$j] = min($col);

}

// JARAK

for($i=0;$i<count($data);$i++){

$s1 = 0;
$s2 = 0;

for($j=0;$j<4;$j++){

$s1 += pow($terbobot[$i][$j]-$ideal_pos[$j],2);

$s2 += pow($terbobot[$i][$j]-$ideal_neg[$j],2);

}

$dplus = sqrt($s1);

$dmin = sqrt($s2);

$v = ($dplus+$dmin)==0 ? 0 : $dmin/($dplus+$dmin);

$hasil[] = [

"nama"=>$nama_arr[$i],
"nilai"=>$v

];

}

// SORT RANKING

usort($hasil,function($a,$b){

return $b['nilai'] <=> $a['nilai'];

});

}

?>

<!DOCTYPE html>
<html>
<head>

<title>SPK TOPSIS Sarana Prasarana</title>

<style>

body{
font-family:Arial;
margin:20px;
}

table{
border-collapse:collapse;
width:100%;
margin-top:10px;
}

table,th,td{
border:1px solid black;
}

th,td{
padding:10px;
text-align:center;
}

th{
background:#ddd;
}

input{
width:100%;
padding:8px;
}

button{
padding:10px 20px;
border:none;
cursor:pointer;
}

.simpan{
background:green;
color:white;
}

.evaluasi{
background:blue;
color:white;
}

</style>

</head>
<body>

<h1>SPK Sarana Prasarana Sekolah</h1>

<!-- KETERANGAN -->

<h2>Keterangan Kriteria</h2>

<table>

<tr>
<th>Kode</th>
<th>Kriteria</th>
</tr>

<tr>
<td>C1</td>
<td>Kondisi Sarpras</td>
</tr>

<tr>
<td>C2</td>
<td>Ketersediaan</td>
</tr>

<tr>
<td>C3</td>
<td>Tingkat Penggunaan</td>
</tr>

<tr>
<td>C4</td>
<td>Pengaruh Pembelajaran</td>
</tr>

</table>

<!-- INPUT -->

<h2>Input Data</h2>

<form method="POST">

<table>

<tr>
<td>Nama Sarpras</td>
<td>
<input type="text" name="nama" required>
</td>
</tr>

<tr>
<td>Kelas / Lokasi</td>
<td>
<input type="text" name="lokasi" required>
</td>
</tr>

<tr>
<td>C1 (Kondisi)</td>
<td>
<input type="number" name="c1" min="1" max="4" required>
</td>
</tr>

<tr>
<td>C2 (Ketersediaan)</td>
<td>
<input type="number" name="c2" min="1" max="4" required>
</td>
</tr>

<tr>
<td>C3 (Tingkat Penggunaan)</td>
<td>
<input type="number" name="c3" min="1" max="4" required>
</td>
</tr>

<tr>
<td>C4 (Pengaruh Pembelajaran)</td>
<td>
<input type="number" name="c4" min="1" max="4" required>
</td>
</tr>

<tr>

<td colspan="2" style="text-align:center;">

<button type="submit" name="simpan" class="simpan">

Simpan Data

</button>

<a href="evaluasi.php">

<button type="button" class="evaluasi">

📊 Evaluasi

</button>

</a>

</td>

</tr>

</table>

</form>

<!-- DATA -->

<h2>Data Alternatif</h2>

<table>

<tr>
<th>No</th>
<th>Nama Sarpras</th>
<th>Kelas / Lokasi</th>
<th>C1</th>
<th>C2</th>
<th>C3</th>
<th>C4</th>
</tr>

<?php

$no=1;

$q2 = mysqli_query($conn,"SELECT * FROM alternatif");

while($d=mysqli_fetch_assoc($q2)){

?>

<tr>

<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['lokasi'] ?></td>
<td><?= $d['c1'] ?></td>
<td><?= $d['c2'] ?></td>
<td><?= $d['c3'] ?></td>
<td><?= $d['c4'] ?></td>

</tr>

<?php } ?>

</table>

<!-- HASIL -->

<h2>Hasil Ranking TOPSIS</h2>

<table>

<tr>
<th>Rank</th>
<th>Nama Sarpras</th>
<th>Nilai Preferensi</th>
</tr>

<?php

$rank=1;

foreach($hasil as $h){

?>

<tr>

<td><?= $rank++ ?></td>
<td><?= $h['nama'] ?></td>
<td><?= round($h['nilai'],3) ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>