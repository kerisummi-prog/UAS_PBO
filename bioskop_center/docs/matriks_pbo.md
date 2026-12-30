| Konsep | File / method | Alasan | Demonstrasi | Hasil |
|---|---|---|---|---|
| Class dan object | classes/*.php | Memisahkan tanggung jawab | demo_konsep.php | Film dan Studio berhasil dibuat |
| Constructor | Film, Studio, Jadwal, Database | Inisialisasi dan validasi | demo_konsep.php | Objek berhasil dibuat |
| Destructor | Database::__destruct() | Mencatat siklus objek | demo_konsep.php | Tercatat dibuat dan dihancurkan |
| Enkapsulasi | Entitas::setNama() | Menjaga data tetap valid | Nama kosong | Ditolak |
| Inheritance | Film, Studio, Jadwal extends Entitas | Berbagi atribut nama | demo_konsep.php | Film turunan Entitas |
| Overriding | Film::info(), Studio::info() | Info berbeda tiap kelas | demo_konsep.php | Menampilkan durasi dan kapasitas |
| Polimorfisme | BioskopRepository::tambah(Entitas) | Satu method untuk semua entitas | demo_crud.php | Pass |
| Overloading dinamis | Entitas::__call() | Mode singkat/lengkap | Argumen salah dan berlebih | Ditolak |
| Final | class Database, Jadwal::hitungSelesai() | Tidak boleh diubah turunan | demo_konsep.php | Selesai 2027-01-03 01:15, Database final |
| Analogi friend | Film::durasiUntuk(Jadwal) | Kolaborasi objek terbatas | demo_konsep.php | Jadwal mendapat durasi film |
| PDO dan CRUD | BioskopRepository | Prepared statement | demo_crud.php | Semua Pass |