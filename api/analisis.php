<?php
require __DIR__ . '/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respon(405, ['error' => 'Metode tidak didukung']);

$catatan = trim(ambil_json()['catatan'] ?? '');
if ($catatan === '') respon(422, ['error' => 'Catatan kosong']);
if (empty($OMNI_KEY) || empty($OMNI_MODEL)) respon(502, ['error' => 'AI belum dikonfigurasi. Pilih kategori manual.']);

$prompt = "Kamu asisten laundry. Baca catatan pelanggan lalu balas HANYA JSON tanpa teks lain: "
    . '{"kategori":"biasa|noda|rawan_luntur","saran":"satu kalimat pendek"}. '
    . "Aturan: kategori hanya salah satu dari tiga itu. Saran maksimal 150 karakter, bahasa Indonesia. "
    . "JANGAN menjanjikan noda pasti hilang; pakai kata seperti 'dicoba' atau 'belum tentu bersih'.";

$ch = curl_init('https://omni.ib-center.com/v1/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $OMNI_KEY],
    CURLOPT_POSTFIELDS => json_encode([
        'model' => $OMNI_MODEL,
        'messages' => [['role' => 'system', 'content' => $prompt], ['role' => 'user', 'content' => $catatan]],
    ]),
]);
$res = curl_exec($ch);
$kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
if ($res === false || $kode !== 200) respon(502, ['error' => 'AI gagal atau lambat. Pilih kategori manual.']);

$isi = json_decode($res, true)['choices'][0]['message']['content'] ?? '';
$isi = trim(preg_replace('/```(?:json)?/', '', $isi));
$d = json_decode($isi, true);
// Periksa keluaran AI sebelum dipakai
if (!is_array($d) || !in_array($d['kategori'] ?? '', ['biasa', 'noda', 'rawan_luntur'], true) || !is_string($d['saran'] ?? null)) {
    respon(502, ['error' => 'Keluaran AI tidak valid. Pilih kategori manual.']);
}
respon(200, ['kategori' => $d['kategori'], 'saran' => mb_substr(trim($d['saran']), 0, 200)]);
