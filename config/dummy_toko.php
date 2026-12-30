<?php

// Data sementara Panel Toko. Nanti diganti query Eloquent milik toko yang sedang login.
$p = fn ($id, $nama, $kategori, $harga, $satuan, $berat, $status, $gambar) => [
    'id' => $id, 'nama' => $nama, 'kategori' => $kategori, 'harga' => $harga,
    'satuan' => $satuan, 'berat' => $berat, 'status' => $status, 'gambar' => $gambar,
    'deskripsi' => "Deskripsi contoh untuk {$nama}.",
];

return [
    'toko' => [
        'nama' => 'UD. Tina Tini Oleh-Oleh Sumbawa',
        'deskripsi' => 'Produsen resmi kue tradisional Manjareal Sasopo Ate dan aneka jajanan khas Sumbawa dengan resep warisan turun-temurun.',
        'alamat' => 'Jl. Kartini No. 14, Sumbawa Besar, NTB',
        'whatsapp' => '',
        'jam' => '',
        'lat' => '',
        'lng' => '',
    ],

    'satuan' => ['Botol', 'Bungkus', 'Kotak', 'Lembar', 'Pcs', 'Toples'],

    'produk' => [
        $p(1, 'Madu Hutan Sumbawa', 'Makanan & Minuman', 85000, 'Botol', '250 ml', 'Tayang', 'madu-super'),
        $p(2, 'Permen Susu Sumbawa', 'Makanan & Minuman', 28000, 'Bungkus', '200 gr', 'Tayang', 'permen-susu'),
        $p(3, 'Kain Tenun Kre Alang', 'Kerajinan & Tekstil', 700000, 'Lembar', '', 'Tayang', 'kre-alang-bintang'),
        $p(4, 'Kopi Robusta Batulanteh', 'Makanan & Minuman', 65000, 'Bungkus', '250 gr', 'Draf', 'kopi-tepal-robusta'),
        $p(5, 'Manjareal Sasopo Ate (Kemasan Kotak)', 'Kue & Jajanan Tradisional', 35000, 'Kotak', '', 'Tayang', 'manjareal-kotak'),
        $p(6, 'Manjareal Raja Rasa (Standing Pouch)', 'Kue & Jajanan Tradisional', 25000, 'Bungkus', '', 'Tayang', 'manjareal-raja-rasa'),
        $p(7, 'Minyak Sumbawa Asli', 'Obat Tradisional & Herbal', 50000, 'Botol', '140 ml', 'Tayang', 'minyak-menjangan'),
        $p(8, 'Susu Kuda Liar Sumbawa', 'Makanan & Minuman', 75000, 'Botol', '500 ml', 'Tayang', 'susu-kuda-liar'),
        $p(9, 'Madu Caca Raw Honey', 'Obat Tradisional & Herbal', 115000, 'Botol', '500 gr', 'Tayang', 'madu-caca'),
        $p(10, 'Kopi Arabika Tepal Drip Bag', 'Makanan & Minuman', 15000, 'Pcs', '12 gr', 'Draf', 'kopi-tepal-japla'),
        $p(11, 'Kain Tenun Kemang Satange', 'Kerajinan & Tekstil', 1150000, 'Lembar', '', 'Tayang', 'kre-alang-kemang-satange'),
        $p(12, 'Madu Hutan Shihhah', 'Obat Tradisional & Herbal', 110000, 'Botol', '500 gr', 'Tayang', 'madu-shihhah'),
    ],
];
