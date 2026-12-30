<?php
final class Database {
    private ?PDO $koneksi = null;
    private static array $log = []; // catatan siklus objek
    public function __construct(string $host = "localhost", string $nama = "db_pbo_bioskop",
        string $user = "root", string $sandi = "") {
        $this->koneksi = new PDO(
            "mysql:host=$host;dbname=$nama;charset=utf8mb4",
            $user, $sandi, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        self::$log[] = "Database dibuat (constructor)";
    }
    public function getKoneksi(): PDO {
        return $this->koneksi;
    }
    public function __destruct() {
        $this->koneksi = null;
        self::$log[] = "Database dihancurkan (destructor)";
    }
    public static function getLog(): array { return self::$log; }
}
