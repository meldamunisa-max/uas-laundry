# Daftar Endpoint (basis: http://localhost/uas-laundry/api/)
Semua endpoint selain login.php memerlukan login (sesi). Tanpa login: 401.

| Metode | Alamat | Fungsi | Contoh permintaan | Contoh jawaban |
|---|---|---|---|---|
| POST | login.php | Login petugas | {"username":"petugas1","password":"laundry123"} | 200 {"login":true,"username":"petugas1"} |
| GET | login.php | Cek status login | - | 200 {"login":true,"username":"petugas1"} |
| DELETE | login.php | Keluar | - | 200 {"login":false} |
| GET | pelanggan.php?cari=dewi | Cari pelanggan (nama/HP) | - | 200 [{"id":1,"nama":"Dewi",...}] |
| GET | pelanggan.php?id=1 | Detail dan riwayat pesanan | - | 200 {"id":1,"nama":"Dewi","riwayat":[...]} |
| POST | pelanggan.php | Tambah pelanggan | {"nama":"Dewi","no_hp":"081234567890","alamat":"Jl. Mawar 5"} | 201 {"id":1,...}; HP kembar: 409 |
| GET | pesanan.php | Daftar kerja (kilat dulu, tanpa diambil/batal) | - | 200 [{"id":2,"paket":"kilat",...}] |
| POST | pesanan.php | Buat pesanan | {"pelanggan_id":1,"berat":3.5,"paket":"kilat","catatan":"Kemeja putih kena kopi","kategori":"noda"} | 201 {"id":2,"status":"diterima"} |
| PUT | pesanan.php?id=2 | Ubah status atau kategori | {"status":"dicuci"} | 200 {"id":2,"diubah":true} |
| POST | analisis.php | AI membaca catatan | {"catatan":"Kemeja putih kena kopi, batik luntur"} | 200 {"kategori":"rawan_luntur","saran":"..."}; gagal: 502 |
