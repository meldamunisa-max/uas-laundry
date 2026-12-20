<?php
require __DIR__ . '/../config.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

function respon($kode, $data) {
    http_response_code($kode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function ambil_json() {
    $d = json_decode(file_get_contents('php://input'), true);
    return is_array($d) ? $d : [];
}
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $e) {
    respon(500, ['error' => 'Koneksi database gagal']);
}
// Semua endpoint wajib login, kecuali login.php
if (basename($_SERVER['SCRIPT_NAME']) !== 'login.php' && empty($_SESSION['petugas_id'])) {
    respon(401, ['error' => 'Silakan login dulu']);
}
