<?php
require_once __DIR__ . "/awal.php";
$hasil = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    cekPost();
    $pdo = $db->getKoneksi();
    $pdo->beginTransaction(); // semua data uji dibatalkan di akhir
    try {
        $hasil["Koneksi"] = true;
        $judul = "Film Uji " . bin2hex(random_bytes(4));
        $id = $r->tambah(new Film($judul, "Drama", 90));
        $hasil["Tambah"] = $id > 0;
        $hasil["Baca"] = $r->detail("film", $id)["nama"] === $judul;
        $hasil["Cari"] = count($r->cari("film", $judul)) === 1;
        $r->ubah(new Film($judul, "Komedi", 90), $id);
        $hasil["Ubah"] = $r->detail("film", $id)["genre"] === "Komedi";
        $r->hapus("film", $id);
        $hasil["Hapus"] = $r->detail("film", $id) === false;
        try { new Film("", "", 0); $hasil["Input salah ditolak"] = false; }
        catch (InvalidArgumentException) { $hasil["Input salah ditolak"] = true; }
        try {
            $r->tambah(new Jadwal(999999, 999999, "2027-01-02", "10:00", new Film("X", "Y", 90), 1000));
            $hasil["Referensi tidak ada ditolak"] = false;
        } catch (PDOException) { $hasil["Referensi tidak ada ditolak"] = true; }
    } catch (PDOException $ex) {
        $hasil["Database"] = false;
    } finally {
        $pdo->rollBack();
    }
}
kepala("Demo CRUD");
echo "<form method='POST'><input type='hidden' name='csrf' value='" . e($_SESSION["csrf"]) . "'><button class='btn'>Jalankan uji</button></form>";
echo "<div class='detail'><table>";
foreach ($hasil as $uji => $ok) echo "<tr><th>" . e($uji) . "</th><td>" . ($ok ? "Pass" : "Fail") . "</td></tr>";
echo "</table></div>";
kaki();
echo "</body></html>";