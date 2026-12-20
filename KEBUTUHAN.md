# Daftar Kebutuhan: Aplikasi Laundry (Studi Kasus 2)

## Dibuat
1. Data pelanggan: nama, nomor HP, alamat. Pelanggan dikenali dari nomor HP (unik, satu HP satu pelanggan). Nama hanya untuk pencarian karena ada empat pelanggan bernama Dewi.
2. Pesanan: pelanggan, berat (kg), paket (reguler/kilat), catatan cucian.
3. Status pesanan: diterima, dicuci, disetrika, siap, diambil. Pesanan batal ditandai batal.
4. Daftar kerja: kilat paling atas, selebihnya urut waktu masuk. Pesanan diambil atau batal tidak ditampilkan.
5. Fitur AI: membaca catatan, menentukan kategori (biasa, noda, rawan luntur) dan memberi saran penanganan pendek. Petugas dapat mengganti kategori. AI tidak boleh menjanjikan noda pasti hilang. Jika AI gagal, pesanan tetap tersimpan dan kategori dipilih manual dengan pesan AI gagal.
6. Riwayat pelanggan: tanggal pesan, paket, status.
7. Login petugas (4 orang) dengan nama pengguna dan kata sandi. Pelanggan tidak memakai aplikasi.

## Dibatalkan
- Poin member: untung masih tipis.
- Peta posisi kurir: pengantaran hanya satu kampung.
- Pengenalan pelanggan dari nama: diganti nomor HP.
- Urutan murni siapa datang duluan: diganti kilat lebih dulu.
