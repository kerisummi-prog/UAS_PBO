<?php
require_once __DIR__ . "/awal.php";
$cari = input($_GET, "cari");
$film = array_column($r->semua("film"), null, "id");
$studio = array_column($r->semua("studio"), null, "id");
// Satu baris per jadwal, lalu film yang belum dijadwalkan
$baris = $pakaiFilm = [];
foreach ($r->semua("jadwal") as $j) {
    $baris[] = [$film[$j["film_id"]], $studio[$j["studio_id"]], $j];
    $pakaiFilm[$j["film_id"]] = true;
}
foreach (array_diff_key($film, $pakaiFilm) as $f) $baris[] = [$f, null, null];
if ($cari !== "") {
    $baris = array_filter($baris, fn($b) => stripos(($b[0]["nama"] ?? "") . " " . ($b[1]["nama"] ?? ""), $cari) !== false);
}
kepala("Dashboard Bioskop Center");
?>
<form method="GET" class="search"><input name="cari" placeholder="Cari judul film atau studio..." value="<?= e($cari) ?>">
<button class="btn">Cari</button><a class="btn btn-cancel" href="index.php">Reset</a></form>
<p><a class="btn" href="form.php">+ Tambah data</a></p>
<table><tr><th>Foto</th><th>Film</th><th>Studio</th><th>Jadwal</th><th>Harga</th><th>Aksi</th></tr>
<?php foreach ($baris as [$f, $s, $j]): ?>
<tr>
<td><?php if (!empty($f["foto"])): ?><img class="poster" src="uploads/<?= e($f["foto"]) ?>" alt="Poster <?= e($f["nama"]) ?>"><?php else: ?>-<?php endif; ?></td>
<td><?= $f ? "<b>" . e($f["nama"]) . "</b><br>" . e($f["genre"]) . ", " . (int)$f["durasi"] . " menit" : "-" ?></td>
<td><?= $s ? e($s["nama"]) . "<br>" . (int)$s["kapasitas"] . " kursi, " . e($s["status"]) : "-" ?></td>
<td><?= $j ? e($j["tanggal"]) . "<br>" . e(substr($j["jam_mulai"], 0, 5) . " - " . substr($j["jam_selesai"], 0, 5)) : "Belum dijadwalkan" ?></td>
<td><?= $j ? "Rp " . number_format((float)$j["harga"], 0, ",", ".") : "-" ?></td>
<td style="white-space:nowrap">
<?php $q = $j ? "jadwal=" . (int)$j["id"] : "film=" . (int)$f["id"]; ?>
<a class="btn" href="detail.php?<?= $q ?>">Detail</a>
<a class="btn btn-edit" href="form.php?<?= $q ?>">Edit</a>
<form method="POST" action="hapus.php" class="inline" onsubmit="return confirm('Hapus baris ini? Film yang tidak dipakai jadwal lain ikut terhapus.')">
<input type="hidden" name="csrf" value="<?= e($_SESSION["csrf"]) ?>">
<input type="hidden" name="jadwal_id" value="<?= (int)($j["id"] ?? 0) ?>">
<input type="hidden" name="film_id" value="<?= (int)($f["id"] ?? 0) ?>">
<button class="btn btn-delete">Hapus</button></form></td>
</tr>
<?php endforeach; if (!$baris) echo "<tr><td colspan='6'>Data tidak ditemukan.</td></tr>"; ?>
</table>
<?php kaki(); ?>
</body></html>
