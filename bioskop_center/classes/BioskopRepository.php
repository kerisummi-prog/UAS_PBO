<?php
require_once __DIR__ . "/Film.php";
require_once __DIR__ . "/Studio.php";
require_once __DIR__ . "/Jadwal.php";
class BioskopRepository {
    public function __construct(private PDO $pdo) {}
    private function jalankan(string $sql, array $p = []): PDOStatement {
        $s = $this->pdo->prepare($sql);
        $s->execute($p);
        return $s;
    }
    private function cek(string $tabel): string {
        if (!in_array($tabel, ["film", "studio", "jadwal"], true)) throw new InvalidArgumentException("Jenis tidak valid");
        return $tabel;
    }
    public function semua(string $tabel, string $cari = ""): array {
        $t = $this->cek($tabel);
        if ($t === "jadwal") {
            return $this->jalankan("SELECT j.*, f.nama film, s.nama studio FROM jadwal j
                JOIN film f ON f.id=j.film_id JOIN studio s ON s.id=j.studio_id
                WHERE f.nama LIKE ? ORDER BY tanggal, jam_mulai", ["%$cari%"])->fetchAll();
        }
        return $this->jalankan("SELECT * FROM $t WHERE nama LIKE ? ORDER BY id DESC", ["%$cari%"])->fetchAll();
    }
    public function detail(string $tabel, int $id): array|false {
        return $this->jalankan("SELECT * FROM {$this->cek($tabel)} WHERE id=?", [$id])->fetch();
    }
    // Hanya Studio 1 sampai 4
    public function studioTetap(): array {
        $nama = array_map(fn($n) => "Studio $n", array_keys(Studio::KAPASITAS));
        $tanda = implode(",", array_fill(0, count($nama), "?"));
        return $this->jalankan("SELECT * FROM studio WHERE nama IN ($tanda) ORDER BY nama", $nama)->fetchAll();
    }
    // Polimorfisme: menerima Film, Studio, atau Jadwal
    public function tambah(Entitas $o): int {
        $d = $o->data();
        $this->jalankan("INSERT INTO {$o->tabel()} (" . implode(",", array_keys($d)) . ") VALUES ("
            . implode(",", array_fill(0, count($d), "?")) . ")", array_values($d));
        return (int)$this->pdo->lastInsertId();
    }
    public function ubah(Entitas $o, int $id): void {
        $d = $o->data();
        $this->jalankan("UPDATE {$o->tabel()} SET " . implode("=?,", array_keys($d)) . "=? WHERE id=?",
            [...array_values($d), $id]);
    }
    public function simpan(Entitas $o, int $id = 0): void {
        $id > 0 ? $this->ubah($o, $id) : $this->tambah($o);
    }
    public function cari(string $tabel, string $kata): array { return $this->semua($tabel, $kata); }
    public function bentrok(Jadwal $j, int $id): bool {
        return $this->jalankan("SELECT COUNT(*) FROM jadwal WHERE studio_id=? AND id<>?
            AND ? < TIMESTAMP(IF(jam_selesai<=jam_mulai, tanggal + INTERVAL 1 DAY, tanggal), jam_selesai)
            AND ? > TIMESTAMP(tanggal, jam_mulai)",
            [$j->getStudioId(), $id, $j->getMulai()->format("Y-m-d H:i:s"),
             $j->hitungSelesai()->format("Y-m-d H:i:s")])->fetchColumn() > 0;
    }
    public function filmDipakai(int $id): bool {
        return $this->jalankan("SELECT COUNT(*) FROM jadwal WHERE film_id=?", [$id])->fetchColumn() > 0;
    }
    public function hapus(string $tabel, int $id): void {
        $this->jalankan("DELETE FROM {$this->cek($tabel)} WHERE id=?", [$id]);
    }
}
