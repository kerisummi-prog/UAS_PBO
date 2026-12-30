<?php
require_once __DIR__ . "/Entitas.php";
class Film extends Entitas {
    public function __construct(string $nama, private string $genre, private int $durasi, private ?string $foto = null) {
        parent::__construct($nama);
        if (trim($genre) === "" || $durasi < 1 || $durasi > 600) {
            throw new InvalidArgumentException("Genre atau durasi (1-600 menit) tidak valid");
        }
    }
    // Analogi friend: method publik yang hanya menerima objek Jadwal.
    // Ini bukan akses private seperti friend di C++.
    public function durasiUntuk(Jadwal $peminta): int { return $this->durasi; }
    public function tabel(): string { return "film"; }
    public function data(): array {
        return ["nama" => $this->nama, "genre" => trim($this->genre), "durasi" => $this->durasi, "foto" => $this->foto];
    }
    public function info(): string { return parent::info() . " | {$this->durasi} menit"; }
}
