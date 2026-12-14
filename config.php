<?php

require_once __DIR__ . "/akademik/helpers/response.php";

mysqli_report(MYSQLI_REPORT_OFF);

// Pengaturan database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_2511530014";

// Koneksi database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Pemeriksaan koneksi
if (!$koneksi) {
    sendResponse(
        false,
        "Koneksi database gagal",
        null,
        500
    );
}