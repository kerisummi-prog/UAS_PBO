<?php
// Satu halaman untuk tambah dan edit: Film, Studio, Jadwal
require_once __DIR__ . "/awal.php";
$jadwalId = (int) input($_GET, "jadwal");
$j = $jadwalId ? $r->detail("jadwal", $jadwalId) : null;
$filmLama = $j ? (int)$j["film_id"] : (int) input($_GET, "film");
$studioLama = $j ? (int)$j["studio_id"] : 0;
$f = $filmLama ? $r->detail("film", $filmLama) : null;
$s = $studioLama ? $r->detail("studio", $studioLama) : null;
$edit = (bool)$f;
$daftarStudio = array_column($r->studioTetap(), null, "id");
if (!$edit && $_GET) exit("Data tidak ditemukan.");
$p = fn(string $k) => input($_POST, $k);
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    cekPost();
    $pdo = $db->getKoneksi();
    $baru = null;
    $buang = null;
    try {
        $pdo->beginTransaction();
        $perlu = $j || $p("tanggal") !== "" || $p("jam_mulai") !== "";

        $filmId = (int)$p("film_id");
        $ubah = $f && $filmId === $filmLama;
        if ($ubah || ($filmId === 0 && (!$edit || $perlu || $p("film_nama") !== ""))) {
            $durasi = (int)$p("durasi");
            if ($ubah && $durasi !== (int)$f["durasi"]) {
                $lain = array_filter($r->semua("jadwal"), fn($x) => $x["film_id"] == $filmId && $x["id"] != $jadwalId);
                if ($lain) throw new InvalidArgumentException("Durasi tidak bisa diubah karena film dipakai jadwal lain");
            }
            new Film($p("film_nama"), $p("genre"), $durasi); // validasi sebelum unggah
            $baru = unggahFoto();
            if ($ubah && $baru) $buang = $f["foto"];
            $r->simpan(new Film($p("film_nama"), $p("genre"), $durasi, $baru ?? ($ubah ? $f["foto"] : null)), $ubah ? $filmId : 0);
            if (!$ubah) $filmId = (int)$pdo->lastInsertId();
        }

        $studioId = (int)$p("studio_id");
        if (isset($daftarStudio[$studioId])) {
            $nomor = (int) substr($daftarStudio[$studioId]["nama"], strlen("Studio "));
            $r->simpan(new Studio($nomor, $p("status")), $studioId);
        } elseif ($studioId !== 0) {
            throw new InvalidArgumentException("Pilih Studio 1 sampai 4");
        }

        if ($perlu) {
            $film = $r->detail("film", $filmId);
            $studio = $r->detail("studio", $studioId);
            if (!$film || !isset($daftarStudio[$studioId])) throw new InvalidArgumentException("Film dan studio wajib diisi untuk jadwal");
            $o = new Jadwal($filmId, $studioId, $p("tanggal"), $p("jam_mulai"), new Film($film["nama"], $film["genre"], (int)$film["durasi"]), (float)$p("harga"));
            $berubah = !$j || $studioId !== $studioLama || $p("tanggal") !== $j["tanggal"]
                || $p("jam_mulai") !== substr($j["jam_mulai"], 0, 5);
            if ($berubah && $studio["status"] !== "tersedia") throw new InvalidArgumentException("Studio tidak tersedia");
            if ($r->bentrok($o, $jadwalId)) throw new InvalidArgumentException("Jadwal bentrok di studio ini");
            $r->simpan($o, $jadwalId);
        }
        $pdo->commit();
        hapusFoto($buang);
        header("Location: index.php"); exit;
    } catch (PDOException | InvalidArgumentException $ex) {
        $pdo->rollBack();
        hapusFoto($baru);
        $pesan = $ex instanceof PDOException ? "Gagal disimpan. Nama mungkin sudah dipakai." : $ex->getMessage();
    }
}
function isian(string $label, string $nama, mixed $awal, bool $wajib, string $tipe = "text"): void {
    $nilai = isset($_POST[$nama]) ? input($_POST, $nama) : $awal;
    echo "<div><label>$label<input name='$nama' type='$tipe'" . ($wajib ? " required" : "") . " value='" . e($nilai) . "'></label></div>";
}
function pilihan(string $jenis, array $data, int $lama): void {
    $dipilih = isset($_POST["{$jenis}_id"]) ? (int)input($_POST, "{$jenis}_id") : $lama;
    echo "<label>Pilih $jenis<select name='{$jenis}_id' id='{$jenis}_id' data-lama='$lama'><option value='0'>+ $jenis baru</option>";
    foreach ($data as $d) {
        echo "<option value='" . (int)$d["id"] . "'" . ($dipilih === (int)$d["id"] ? " selected" : "") . ">" . e($d["nama"]) . "</option>";
    }
    echo "</select></label>";
}
kepala($edit ? "Edit Jadwal Tayang" : "Tambah Jadwal Tayang");
if ($pesan) echo "<p><b>" . e($pesan) . "</b></p>";
?>
<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?= e($_SESSION["csrf"]) ?>">
<h2>Film</h2>
<?php pilihan("film", $r->semua("film"), $f ? $filmLama : 0); ?>
<fieldset id="film_baru" class="form-grid">
<?php isian("Judul", "film_nama", $f["nama"] ?? "", !$edit || $f); isian("Genre", "genre", $f["genre"] ?? "", !$edit || $f);
isian("Durasi (menit)", "durasi", $f["durasi"] ?? "", !$edit || $f, "number"); ?>
<div><label>Foto poster (maks 10 MB)<input type="file" name="foto" accept="image/jpeg,image/png,image/webp"></label>
<?php if (!empty($f["foto"])) echo "<img class='poster' src='uploads/" . e($f["foto"]) . "' alt='Poster saat ini'>"; ?></div>
</fieldset>
<h2>Studio</h2>
<?php
$pilihStudio = isset($_POST["studio_id"]) ? (int)input($_POST, "studio_id") : $studioLama;
$aktif = $daftarStudio[$pilihStudio] ?? null;
$status = $_POST["status"] ?? $aktif["status"] ?? "tersedia";
?>
<label>Pilih studio<select name="studio_id" id="studio_id"<?= $j ? " required" : "" ?>>
<option value="">-- pilih studio --</option>
<?php foreach ($daftarStudio as $id => $d) {
    echo "<option value='" . (int)$id . "' data-kapasitas='" . (int)$d["kapasitas"] . "' data-status='" . e($d["status"]) . "'"
        . ($pilihStudio === (int)$id ? " selected" : "") . ">" . e($d["nama"]) . "</option>";
} ?>
</select></label>
<div class="form-grid">
<div><label>Kapasitas<input id="kapasitas" type="number" readonly value="<?= e($aktif["kapasitas"] ?? "") ?>"></label></div>
<div><label>Status<select name="status" id="status"><?php foreach (Studio::STATUS as $o) echo "<option" . ($o === $status ? " selected" : "") . ">$o</option>"; ?></select></label></div>
</div>
<h2>Jadwal</h2>
<?php if (!$j) echo "<p>Opsional. Isi studio, tanggal, dan jam kalau mau sekalian dijadwalkan.</p>"; ?>
<div class="form-grid">
<?php isian("Tanggal", "tanggal", $j["tanggal"] ?? "", (bool)$j, "date");
isian("Jam mulai", "jam_mulai", substr($j["jam_mulai"] ?? "", 0, 5), (bool)$j, "time");
isian("Harga", "harga", $j["harga"] ?? "35000", true, "number"); ?>
</div>
<button class="btn">Simpan semua</button> <a class="btn btn-cancel" href="index.php">Batal</a>
</form>
<?php kaki(); ?>
<script>
// Isian film tampil untuk data baru atau data yang sedang diedit
const pilih = document.getElementById("film_id");
const kotak = document.getElementById("film_baru");
const atur = () => { kotak.disabled = kotak.hidden = pilih.value !== "0" && pilih.value !== pilih.dataset.lama; };
pilih.onchange = () => {
    atur();
    // Data baru mulai dari isian kosong, kembali ke data lama memulihkan nilainya
    if (pilih.dataset.lama !== "0") {
        kotak.querySelectorAll("input:not([type=file])").forEach(i => i.value = pilih.value === "0" ? "" : i.defaultValue);
    }
};
atur();
// Kapasitas dan status mengikuti studio yang dipilih
const studio = document.getElementById("studio_id");
studio.onchange = () => {
    const d = studio.selectedOptions[0].dataset;
    document.getElementById("kapasitas").value = d.kapasitas || "";
    document.getElementById("status").value = d.status || "tersedia";
};
</script></body></html>
