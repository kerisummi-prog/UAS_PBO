<?php
session_start();
require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/classes/BioskopRepository.php";
$_SESSION["csrf"] ??= bin2hex(random_bytes(32));
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
function input(array $a, string $k): string { return is_string($a[$k] ?? null) ? trim($a[$k]) : ""; }
function cekPost(): void {
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf"], input($_POST, "csrf"))) {
        exit("Request tidak valid.");
    }
}
function kepala(string $judul): void {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1"><title>' . e($judul)
        . '</title><link rel="stylesheet" href="assets/style.css?v=3"></head><body>'
        . '<header class="atas"><div><h1>Bioskop Center</h1>Praktikum PBO</div>'
        . '<nav><a href="index.php">Dashboard</a><a href="form.php">Tambah data</a></nav></header>'
        . '<div class="panggung"><div class="popcorn" aria-hidden="true"></div><p>Now playing</p></div>'
        . '<main class="container"><section class="card"><h2>' . e($judul) . '</h2>';
}
function kaki(): void {
    echo '</section></main><footer><strong>Bioskop Center</strong>'
        . '<a href="index.php">Dashboard</a><a href="form.php">Tambah data</a></footer>';
}
function unggahFoto(): ?string {
    $f = $_FILES["foto"] ?? null;
    if (!$f || $f["error"] === UPLOAD_ERR_NO_FILE) return null;
    $info = $f["error"] === UPLOAD_ERR_OK ? @getimagesize($f["tmp_name"]) : false;
    $ext = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"][$info["mime"] ?? ""] ?? null;
    if (!$ext || $f["size"] > 10 * 1024 * 1024) throw new InvalidArgumentException("Foto harus JPG/PNG/WEBP, maksimal 10 MB");
    $nama = bin2hex(random_bytes(8)) . ".$ext";
    if (!move_uploaded_file($f["tmp_name"], __DIR__ . "/uploads/$nama")) {
        throw new InvalidArgumentException("Foto gagal disimpan");
    }
    return $nama;
}
function hapusFoto(?string $nama): void {
    if ($nama && is_file(__DIR__ . "/uploads/" . basename($nama))) unlink(__DIR__ . "/uploads/" . basename($nama));
}
try {
    $db = new Database();
    $r = new BioskopRepository($db->getKoneksi());
} catch (PDOException $ex) { exit("Gagal mengakses database."); }
