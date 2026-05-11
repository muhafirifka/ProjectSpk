<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$spk = [
    "Proyektor"=>1,
    "Papan Tulis"=>2,
    "Kipas Angin"=>3
];

$pakar = [
    "Proyektor"=>1,
    "Papan Tulis"=>2,
    "Kipas Angin"=>3
];

$n=count($spk);
$sum_d2=0;

foreach($spk as $nama=>$rank){
    $d=$rank-$pakar[$nama];
    $sum_d2+=$d*$d;
}

$rs=1-(6*$sum_d2)/($n*($n*$n-1));

$top_spk=array_search(1,$spk);
$top_pakar=array_search(1,$pakar);
$akurasi=($top_spk==$top_pakar)?100:0;
?>

<h2>Evaluasi SPK</h2>

<a href="index.php">⬅ Kembali</a>

<p>Spearman: <b><?= $rs ?></b></p>
<p>Akurasi Top-1: <b><?= $akurasi ?>%</b></p>