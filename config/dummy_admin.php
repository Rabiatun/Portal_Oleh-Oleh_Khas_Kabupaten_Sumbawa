<?php
$p = fn ($nama, $lokasi, $tgl) => compact('nama', 'lokasi', 'tgl');
return ['pengajuan' => [
    1 => $p('Dapur Sari Samawa', 'Sumbawa Besar', '2026-12-10'),
    2 => $p('Tenun Lestari Poto', 'Moyo Hilir', '2026-12-07'),
    3 => $p('Oleh-Oleh Lembah Moyo', 'Moyo Hulu', '2026-12-06'),
    4 => $p('Kopi Bukit Batulanteh', 'Batulanteh', '2026-12-01'),
    5 => $p('Madu Lestari Samawa', 'Lantung', '2026-11-28'),
    6 => $p('Dapur Rasa Alas', 'Alas', '2026-11-25'),
]];
