<?php
require_once __DIR__ . "/awal.php";
cekPost();
$jadwalId = (int) input($_POST, "jadwal_id");
$filmId = (int) input($_POST, "film_id");
$pdo = $db->getKoneksi();
try {
    $pdo->beginTransaction();
    if ($jadwalId > 0) {
        $j = $r->detail("jadwal", $jadwalId);
        if (!$j) throw new InvalidArgumentException("Jadwal tidak ditemukan");
        $filmId = (int)$j["film_id"];
        $r->hapus("jadwal", $jadwalId);
    }
    // Studio tidak pernah dihapus, hanya film yang tidak dipakai
    $foto = null;
    if ($filmId > 0 && !$r->filmDipakai($filmId)) {
        $foto = $r->detail("film", $filmId)["foto"] ?? null;
        $r->hapus("film", $filmId);
    }
    $pdo->commit();
    hapusFoto($foto);
    header("Location: index.php"); exit;
} catch (PDOException | InvalidArgumentException $ex) {
    $pdo->rollBack();
    echo "Data gagal dihapus.";
}
echo '<br><a href="index.php">Kembali</a>';
