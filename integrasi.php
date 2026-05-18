<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

// ================= KONEKSI =================

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "spk"
);

// ================= AMBIL DATA =================

$q = mysqli_query(
    $conn,
    "SELECT * FROM alternatif"
);

$data = mysqli_fetch_all(
    $q,
    MYSQLI_ASSOC
);

// ================= ARRAY HASIL =================

$hasil = [];

// ================= LOOP DATA =================

foreach($data as $d){

    // ================= PAYLOAD =================

    $payload = [

        "nama"=>$d['nama'],

        "kondisi"=>(float)$d['c1'],
        "ketersediaan"=>(float)$d['c2'],
        "penggunaan"=>(float)$d['c3'],
        "pengaruh"=>(float)$d['c4']

    ];

    // ================= CURL =================

    $ch = curl_init();

    curl_setopt(
        $ch,
        CURLOPT_URL,
        "http://127.0.0.1:8000/prediksi"
    );

    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

    curl_setopt($ch,CURLOPT_POST,true);

    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        json_encode($payload)
    );

    curl_setopt(
        $ch,
        CURLOPT_HTTPHEADER,
        [
            'Content-Type: application/json'
        ]
    );

    $response = curl_exec($ch);

    curl_close($ch);

    // ================= DECODE JSON =================

    $ml = json_decode($response,true);

    // ================= CEK RESPONSE =================

    if(!$ml){

        $ml = [

            "keterangan"=>"API Error",
            "probabilitas"=>0

        ];

    }

    // ================= TOPSIS =================

    $skor_topsis = (

        $d['c1'] +
        $d['c2'] +
        $d['c3'] +
        $d['c4']

    ) / 16;

    // ================= HYBRID =================

    $skor_hybrid =

        (0.7 * $skor_topsis)

        +

        (0.3 * $ml['probabilitas']);

    // ================= SIMPAN =================

    $hasil[] = [

        "nama"=>$d['nama'],
        "lokasi"=>$d['lokasi'],

        "topsis"=>round($skor_topsis,3),

        "ml"=>$ml['keterangan'],

        "probabilitas"=>$ml['probabilitas'],

        "hybrid"=>round($skor_hybrid,3)

    ];

}

// ================= SORT =================

usort($hasil,function($a,$b){

    return $b['hybrid'] <=> $a['hybrid'];

});

?>

<!DOCTYPE html>
<html>
<head>

<title>Integrasi SPK + Machine Learning</title>

<style>

body{

    font-family:Arial;
    margin:20px;

}

table{

    border-collapse:collapse;
    width:100%;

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

</style>

</head>
<body>

<h1>Integrasi TOPSIS + Machine Learning</h1>

<table>

<tr>

<th>Rank</th>
<th>Nama</th>
<th>Lokasi</th>
<th>Skor TOPSIS</th>
<th>Prediksi ML</th>
<th>Probabilitas ML</th>
<th>Skor Hybrid</th>

</tr>

<?php

$rank = 1;

foreach($hasil as $h){

?>

<tr>

<td><?= $rank++ ?></td>

<td><?= $h['nama'] ?></td>

<td><?= $h['lokasi'] ?></td>

<td><?= $h['topsis'] ?></td>

<td><?= $h['ml'] ?></td>

<td><?= $h['probabilitas'] ?></td>

<td><?= $h['hybrid'] ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>