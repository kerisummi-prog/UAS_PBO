<?php
require_once __DIR__ . "/Entitas.php";
require_once __DIR__ . "/Film.php";
class Jadwal extends Entitas {
    private DateTimeImmutable $mulai;
    private int $durasi;
    public function __construct(private int $filmId, private int $studioId, string $tanggal,
        string $jam, Film $film, private float $harga) {
        parent::__construct("Jadwal $tanggal $jam");
        $jam = substr($jam, 0, 5);
        $m = DateTimeImmutable::createFromFormat("!Y-m-d H:i", "$tanggal $jam");
        if (!$m || $m->format("Y-m-d H:i") !== "$tanggal $jam" || $harga < 0) {
            throw new InvalidArgumentException("Tanggal, jam, atau harga tidak valid");
        }
        $this->mulai = $m;
        $this->durasi = $film->durasiUntuk($this);
    }
    // Durasi film + jeda bersih-bersih 15 menit
    final public function hitungSelesai(): DateTimeImmutable {
        return $this->mulai->modify("+" . ($this->durasi + 15) . " minutes");
    }
    public function getMulai(): DateTimeImmutable { return $this->mulai; }
    public function getStudioId(): int { return $this->studioId; }
    public function tabel(): string { return "jadwal"; }
    public function data(): array {
        return ["film_id" => $this->filmId, "studio_id" => $this->studioId,
            "tanggal" => $this->mulai->format("Y-m-d"), "jam_mulai" => $this->mulai->format("H:i:s"),
            "jam_selesai" => $this->hitungSelesai()->format("H:i:s"), "harga" => $this->harga];
    }
}
