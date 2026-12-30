<?php
require_once __DIR__ . "/awal.php";
$jid = (int) input($_GET, "jadwal");
$j = $jid ? $r->detail("jadwal", $jid) : null;
$f = $r->detail("film", $j ? (int)$j["film_id"] : (int) input($_GET, "film"));
if (!$f) exit("Data tidak ditemukan.");
$s = $j ? $r->detail("studio", (int)$j["studio_id"]) : null;
$data = ["Judul" => $f["nama"], "Genre" => $f["genre"], "Durasi" => $f["durasi"] . " menit"];
if ($j) {
    $data += ["Studio" => $s["nama"], "Kapasitas" => $s["kapasitas"] . " kursi", "Status studio" => $s["status"],
        "Tanggal" => $j["tanggal"], "Jam" => substr($j["jam_mulai"], 0, 5) . " - " . substr($j["jam_selesai"], 0, 5),
        "Harga" => "Rp " . number_format((float)$j["harga"], 0, ",", ".")];
}
kepala("Detail Data");
echo "<div class='detail'>";
if ($f["foto"]) echo "<img class='poster' src='uploads/" . e($f["foto"]) . "' alt='Poster'>";
echo "<table>";
foreach ($data as $label => $nilai) echo "<tr><th>" . e($label) . "</th><td>" . e($nilai) . "</td></tr>";
echo "</table></div><p><a class='btn' href='index.php'>Kembali</a></p>";
kaki();
echo "</body></html>";
