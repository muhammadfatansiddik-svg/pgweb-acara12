<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kecamatan"; // Nama database: kecamatan

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Koneksi database gagal: " . $conn->connect_error]);
    exit;
}

// Nama tabel juga: kecamatan
$sql = "SELECT id, kecamatan, luas, jumlah_penduduk, latitude, longitude 
        FROM kecamatan 
        WHERE latitude IS NOT NULL AND longitude IS NOT NULL";

$result = $conn->query($sql);

$features = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $features[] = [
            "type" => "Feature",
            "geometry" => [
                "type" => "Point",
                "coordinates" => [
                    (float)$row["longitude"],
                    (float)$row["latitude"]
                ]
            ],
            "properties" => [
                "id" => $row["id"],
                "kecamatan" => $row["kecamatan"],
                "luas" => $row["luas"],
                "jumlah_penduduk" => $row["jumlah_penduduk"]
            ]
        ];
    }
}

echo json_encode([
    "type" => "FeatureCollection",
    "features" => $features
]);

$conn->close();
?>