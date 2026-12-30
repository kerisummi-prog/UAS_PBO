<?php
abstract class Entitas {
    protected string $nama;
    public function __construct(string $nama) { $this->setNama($nama); }
    public function getNama(): string { return $this->nama; }
    public function setNama(string $nama): void {
        $nama = trim($nama);
        if ($nama === "" || mb_strlen($nama) > 100) {
            throw new InvalidArgumentException("Nama wajib diisi, maksimal 100 karakter");
        }
        $this->nama = $nama;
    }
    abstract public function tabel(): string;
    abstract public function data(): array; // kolom => nilai
    public function info(): string { return $this->nama; }
    // Overloading dinamis: nama method, jumlah, dan isi argumen diperiksa
    public function __call(string $method, array $args): mixed {
        if ($method !== "tampilkan") throw new BadMethodCallException("Method $method tidak dikenal");
        if (count($args) > 1) throw new InvalidArgumentException("tampilkan() maksimal 1 argumen");
        $mode = $args[0] ?? "singkat";
        if (!in_array($mode, ["singkat", "lengkap"], true)) {
            throw new InvalidArgumentException("Argumen harus 'singkat' atau 'lengkap'");
        }
        return $mode === "lengkap" ? $this->info() : $this->nama;
    }
}
