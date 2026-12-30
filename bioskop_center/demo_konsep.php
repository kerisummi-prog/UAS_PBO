<?php
require_once __DIR__ . "/awal.php";
kepala("Demo Konsep PBO");
function baris(string $konsep, $hasil): void { echo "<tr><th>" . e($konsep) . "</th><td>" . e($hasil) . "</td></tr>"; }
function tangkap(callable $aksi): string {
    try { $aksi(); return "Diterima"; }
    catch (Exception $ex) { return "Ditolak: " . ($ex instanceof PDOException ? "koneksi gagal" : $ex->getMessage()); }
}
$film = new Film("Petualangan Senja", "Drama", 120);
$studio = new Studio(1, "tersedia");
$jadwal = new Jadwal(1, 1, "2027-01-02", "23:00", $film, 35000);
echo "<div class='detail'><table>";
baris("Class, object, constructor", get_class($film) . " dan " . get_class($studio) . " berhasil dibuat");
baris("Enkapsulasi (validasi)", tangkap(fn() => $film->setNama("")));
baris("Inheritance", "Film turunan " . get_parent_class($film));
foreach ([$film, $studio] as $o) baris("Overriding dan polimorfisme: info()", $o->info());
baris("__call() valid", $studio->tampilkan("lengkap"));
baris("__call() argumen salah", tangkap(fn() => $film->tampilkan("abc")));
baris("__call() argumen berlebih", tangkap(fn() => $film->tampilkan("lengkap", "x")));
baris("Final method hitungSelesai()", $jadwal->hitungSelesai()->format("Y-m-d H:i"));
baris("Final class Database", (new ReflectionClass("Database"))->isFinal() ? "Ya" : "Tidak");
baris("Analogi friend", "Jadwal mengambil durasi lewat Film::durasiUntuk()");
$sementara = new Database();
unset($sementara);
baris("Destructor", implode(" | ", array_slice(Database::getLog(), -2)));
baris("Koneksi gagal", tangkap(fn() => new Database(nama: "tidak_ada")));
echo "</table></div>";
kaki();
echo "</body></html>";