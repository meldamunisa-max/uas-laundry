<?php
require __DIR__ . '/koneksi.php';
$m = $_SERVER['REQUEST_METHOD'];
$PAKET = ['reguler', 'kilat'];
$STATUS = ['diterima', 'dicuci', 'disetrika', 'siap', 'diambil', 'batal'];
$KATEGORI = ['biasa', 'noda', 'rawan_luntur'];

// Daftar kerja: kilat paling atas, lalu urut waktu masuk. Diambil/batal disembunyikan.
if ($m === 'GET') {
    $s = $pdo->query("SELECT p.id, p.pelanggan_id, pl.nama, pl.no_hp, p.berat, p.paket, p.catatan,
                             p.kategori, p.saran_ai, p.status, p.dibuat_pada
                      FROM pesanan p JOIN pelanggan pl ON pl.id = p.pelanggan_id
                      WHERE p.status NOT IN ('diambil','batal')
                      ORDER BY (p.paket = 'kilat') DESC, p.dibuat_pada ASC");
    respon(200, $s->fetchAll());
}

if ($m === 'POST') {
    $d = ambil_json();
    $pid = (int)($d['pelanggan_id'] ?? 0);
    $berat = $d['berat'] ?? null;
    $paket = $d['paket'] ?? '';
    $catatan = trim($d['catatan'] ?? '');
    $kategori = $d['kategori'] ?? 'biasa';
    $saran = trim($d['saran_ai'] ?? '');
    if (!is_numeric($berat) || $berat <= 0) respon(422, ['error' => 'Berat harus angka lebih dari 0']);
    if (!in_array($paket, $PAKET, true)) respon(422, ['error' => 'Paket harus reguler atau kilat']);
    if (!in_array($kategori, $KATEGORI, true)) respon(422, ['error' => 'Kategori tidak valid']);
    $c = $pdo->prepare('SELECT id FROM pelanggan WHERE id = ?');
    $c->execute([$pid]);
    if (!$c->fetch()) respon(404, ['error' => 'Pelanggan tidak ditemukan']);
    $s = $pdo->prepare('INSERT INTO pesanan (pelanggan_id, berat, paket, catatan, kategori, saran_ai) VALUES (?,?,?,?,?,?)');
    $s->execute([$pid, $berat, $paket, $catatan, $kategori, $saran === '' ? null : mb_substr($saran, 0, 255)]);
    respon(201, ['id' => (int)$pdo->lastInsertId(), 'status' => 'diterima']);
}

// Ubah status / kategori: pesanan.php?id=1
if ($m === 'PUT') {
    $id = (int)($_GET['id'] ?? 0);
    $d = ambil_json();
    $c = $pdo->prepare('SELECT id FROM pesanan WHERE id = ?');
    $c->execute([$id]);
    if (!$c->fetch()) respon(404, ['error' => 'Pesanan tidak ditemukan']);
    $set = []; $isi = [];
    if (isset($d['status'])) {
        if (!in_array($d['status'], $STATUS, true)) respon(422, ['error' => 'Status tidak valid']);
        $set[] = 'status = ?'; $isi[] = $d['status'];
    }
    if (isset($d['kategori'])) {
        if (!in_array($d['kategori'], $KATEGORI, true)) respon(422, ['error' => 'Kategori tidak valid']);
        $set[] = 'kategori = ?'; $isi[] = $d['kategori'];
    }
    if (!$set) respon(422, ['error' => 'Isi status atau kategori']);
    $isi[] = $id;
    $pdo->prepare('UPDATE pesanan SET ' . implode(', ', $set) . ' WHERE id = ?')->execute($isi);
    respon(200, ['id' => $id, 'diubah' => true]);
}

respon(405, ['error' => 'Metode tidak didukung']);
