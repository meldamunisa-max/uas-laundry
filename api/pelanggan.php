<?php
require __DIR__ . '/koneksi.php';
$metode = $_SERVER['REQUEST_METHOD'];

if ($metode === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $s = $pdo->prepare('SELECT * FROM pelanggan WHERE id = ?');
        $s->execute([$id]);
        $p = $s->fetch();
        if (!$p) respon(404, ['error' => 'Pelanggan tidak ditemukan']);

        $r = $pdo->prepare('SELECT id, dibuat_pada, paket, status FROM pesanan
                            WHERE pelanggan_id = ? ORDER BY dibuat_pada DESC');
        $r->execute([$id]);
        $p['riwayat'] = $r->fetchAll();
        respon(200, $p);
    }

    $cari = trim($_GET['cari'] ?? '');
    $like = "%$cari%";
    $s = $pdo->prepare('SELECT * FROM pelanggan WHERE nama LIKE ? OR no_hp LIKE ? ORDER BY nama');
    $s->execute([$like, $like]);
    respon(200, $s->fetchAll());
}

if ($metode === 'POST') {
    $d = ambil_json();
    $nama   = trim($d['nama'] ?? '');
    $hp     = trim($d['no_hp'] ?? '');
    $alamat = trim($d['alamat'] ?? '');

    if ($nama === '' || $alamat === '') respon(422, ['error' => 'Nama dan alamat wajib diisi']);
    if (!preg_match('/^[0-9]{10,15}$/', $hp)) respon(422, ['error' => 'Nomor HP harus 10-15 angka']);

    try {
        $s = $pdo->prepare('INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)');
        $s->execute([$nama, $hp, $alamat]);
        respon(201, ['id' => (int)$pdo->lastInsertId(), 'nama' => $nama, 'no_hp' => $hp, 'alamat' => $alamat]);
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) respon(409, ['error' => 'Nomor HP sudah terdaftar']);
        respon(500, ['error' => 'Gagal menyimpan']);
    }
}

respon(405, ['error' => 'Metode tidak didukung']);