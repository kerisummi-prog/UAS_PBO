<?php
require_once __DIR__ . "/Entitas.php";
class Studio extends Entitas {
    public const STATUS = ["tersedia", "perawatan", "tidak_tersedia"];
    // Nomor studio => kapasitas tetap
    public const KAPASITAS = [1 => 30, 2 => 40, 3 => 50, 4 => 60];
    private int $kapasitas;
    public function __construct(int $nomor, private string $status) {
        if (!isset(self::KAPASITAS[$nomor]) || !in_array($status, self::STATUS, true)) {
            throw new InvalidArgumentException("Studio atau status tidak valid");
        }
        parent::__construct("Studio $nomor");
        $this->kapasitas = self::KAPASITAS[$nomor];
    }
    public function tabel(): string { return "studio"; }
    public function data(): array {
        return ["nama" => $this->nama, "kapasitas" => $this->kapasitas, "status" => $this->status];
    }
    public function info(): string { return parent::info() . " | {$this->kapasitas} kursi"; }
}
