<?php
require __DIR__ . '/koneksi.php';
$m = $_SERVER['REQUEST_METHOD'];

if ($m === 'GET') respon(200, ['login' => !empty($_SESSION['petugas_id']), 'username' => $_SESSION['username'] ?? null]);

if ($m === 'POST') {
    $d = ambil_json();
    $u = trim($d['username'] ?? '');
    $p = (string)($d['password'] ?? '');
    if ($u === '' || $p === '') respon(422, ['error' => 'Isi nama pengguna dan kata sandi']);
    $s = $pdo->prepare('SELECT id, password_hash FROM petugas WHERE username = ?');
    $s->execute([$u]);
    $r = $s->fetch();
    if (!$r || !password_verify($p, $r['password_hash'])) respon(401, ['error' => 'Nama pengguna atau kata sandi salah']);
    session_regenerate_id(true);
    $_SESSION['petugas_id'] = $r['id'];
    $_SESSION['username'] = $u;
    respon(200, ['login' => true, 'username' => $u]);
}

if ($m === 'DELETE') { session_destroy(); respon(200, ['login' => false]); }

respon(405, ['error' => 'Metode tidak didukung']);
