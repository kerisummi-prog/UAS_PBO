Diuji 28-12-2026 lewat request HTTP (curl), PHP CLI server dan MariaDB di Linux. Uji ulang di XAMPP + browser sebelum dikumpulkan.

| ID | Skenario | Hasil yang diharapkan | Aktual / status |
|---|---|---|---|
| 01 | Koneksi valid | PDO terhubung | Terhubung - Pass |
| 02 | Koneksi gagal | Pesan terkendali | "Gagal mengakses database." - Pass |
| 03 | Tambah data | Data tersimpan | Film dan jadwal tersimpan - Pass |
| 04 | Lihat detail | Detail sesuai data | Detail sesuai - Pass |
| 05 | Ubah data | Perubahan tersimpan | Judul, jam, harga berubah - Pass |
| 06 | Hapus data | Terhapus jika diizinkan | Jadwal terhapus - Pass |
| 07 | Cari data | Sesuai kata kunci | Film ditemukan - Pass |
| 08 | Input kosong / salah | Ditolak | Muncul pesan validasi - Pass |
| 09 | Foreign key tidak valid | Ditolak | Ditolak - Pass |
| 10 | Input petik / HTML | Diproses aman | Tampil sebagai teks - Pass |
| 11 | POST tanpa token CSRF | Ditolak | "Request tidak valid." - Pass |
| 12 | Demo PBO | Konsep terbukti | demo_konsep.php tampil - Pass |
| 13 | Buka ulang browser | Data tetap tersimpan | Diuji dengan sesi HTTP baru; ulangi di browser |
