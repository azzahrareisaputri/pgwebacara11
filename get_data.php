<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kecamatan"; // database kamu

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => $conn->connect_error]));
}

// QUERY TABEL PENDUDUK
$sql = "
SELECT 
    id,
    kecamatan,
    latitude,
    longitude,
    luas,
    jumlah_penduduk
FROM penduduk
";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>