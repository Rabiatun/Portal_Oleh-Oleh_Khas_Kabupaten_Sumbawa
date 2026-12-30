<?php

// Data sementara untuk slicing. Nanti diganti query Eloquent saat masuk tahap database.
return [
    'kategori' => [
        'Makanan & Minuman',
        'Minuman Tradisional',
        'Obat Tradisional & Herbal',
        'Kue & Jajanan Tradisional',
        'Kerajinan & Tekstil',
    ],

    'kategori_usaha' => [
        'Kuliner & oleh-oleh',
        'Madu & hasil hutan',
        'Tenun & kerajinan',
        'Kopi & minuman',
        'Minuman tradisional',
        'Obat tradisional & herbal',
    ],

    'kecamatan' => [
        'Alas', 'Alas Barat', 'Batulanteh', 'Buer', 'Empang', 'Labangka', 'Labuhan Badas', 'Lantung',
        'Lape', 'Lenangguar', 'Lopok', 'Lunyuk', 'Maronge', 'Moyo Hilir', 'Moyo Hulu', 'Moyo Utara',
        'Orong Telu', 'Plampang', 'Rhee', 'Ropang', 'Sumbawa', 'Tarano', 'Unter Iwes', 'Utan',
    ],

    'produk' => [
        ['id' => 1, 'nama' => 'Manjareal Sasopo Ate (Kemasan Kotak)', 'kategori' => 'Kue & Jajanan Tradisional', 'harga' => 35000, 'gambar' => 'manjareal-kotak', 'toko' => 'UD. Tina Tini Oleh-Oleh Sumbawa', 'deskripsi' => 'Kue kacang khas Sumbawa bercita rasa manis dan gurih yang dibungkus daun lontar kering berbentuk bunga. Dikemas dalam kotak elegan sehingga praktis dijadikan buah tangan.'],
        ['id' => 2, 'nama' => 'Minyak Sumbawa Asli Cap Menjangan 140ml', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 50000, 'gambar' => 'minyak-menjangan', 'toko' => 'Minyak Sumbawa & Herbal Nusantara', 'deskripsi' => 'Minyak gosok herbal tradisional warisan Sumbawa yang diracik dari rempah pilihan untuk membantu meredakan pegal linu, salah urat, masuk angin, dan luka ringan.'],
        ['id' => 3, 'nama' => 'Madu Hutan Sumbawa Shihhah 500gr', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 110000, 'gambar' => 'madu-shihhah', 'toko' => 'Berkah Madu Hutan Sumbawa', 'deskripsi' => 'Madu hutan mentah murni tanpa proses pasteurisasi yang dipanen langsung dari pedalaman hutan Kecamatan Alas, Sumbawa, menjaga keutuhan enzim alami dan khasiatnya.'],
        ['id' => 4, 'nama' => 'Madu Hutan Asli Sumbawa Super 200gr', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 65000, 'gambar' => 'madu-super', 'toko' => 'Arti Madu & Sari Alam Sumbawa', 'deskripsi' => 'Madu hutan murni dari lebah liar Apis dorsata Sumbawa yang kaya akan propolis, royal jelly, dan bee pollen untuk membantu menjaga daya tahan tubuh sehari-hari.'],
        ['id' => 5, 'nama' => 'Susu Kuda Liar Asli Sumbawa 500ml', 'kategori' => 'Makanan & Minuman', 'harga' => 75000, 'gambar' => 'susu-kuda-liar', 'toko' => 'Susu Kuda Liar Sumbawa Original', 'deskripsi' => 'Susu kuda liar murni dari peternakan Moyo Utara yang difermentasi secara alami, dikenal luas berkhasiat untuk membantu memulihkan stamina dan menjaga kesehatan tubuh.'],
        ['id' => 6, 'nama' => 'Manjareal Raja Rasa (Standing Pouch)', 'kategori' => 'Kue & Jajanan Tradisional', 'harga' => 25000, 'gambar' => 'manjareal-raja-rasa', 'toko' => 'UD. Tina Tini Oleh-Oleh Sumbawa', 'deskripsi' => 'Kue kacang tradisional Sumbawa dengan tekstur lembut yang berpadu rasa manis legit dan gurih, dikemas dalam standing pouch modern yang praktis untuk camilan keluarga.'],
        ['id' => 7, 'nama' => 'Kain Tenun Kre Alang Motif Bintang', 'kategori' => 'Kerajinan & Tekstil', 'harga' => 700000, 'gambar' => 'kre-alang-bintang', 'toko' => 'Galeri Tenun Kre Alang Sumbawa', 'deskripsi' => 'Kain tenun ikat tradisional khas Sumbawa dengan perpaduan warna ungu elegan dan benang keemasan bermotif geometris bintang, ditenun secara manual oleh perajin lokal.'],
        ['id' => 8, 'nama' => 'Kain Tenun Kre Alang Motif Kemang Satange', 'kategori' => 'Kerajinan & Tekstil', 'harga' => 1150000, 'gambar' => 'kre-alang-kemang-satange', 'toko' => 'Galeri Tenun Kre Alang Sumbawa', 'deskripsi' => 'Kain tenun songket khas Sumbawa berwarna merah marun berhias motif klasik Kemang Satange berwarna emas, memberikan kesan mewah untuk busana adat maupun acara formal.'],
        ['id' => 9, 'nama' => 'Kopi Bubuk Organik Tepal Sumbawa (Robusta)', 'kategori' => 'Makanan & Minuman', 'harga' => 45000, 'gambar' => 'kopi-tepal-robusta', 'toko' => null, 'deskripsi' => 'Kopi bubuk murni jenis Robusta organik yang ditanam dan diolah langsung oleh petani dataran tinggi Desa Tepal, Sumbawa, menghadirkan aroma kuat dan cita rasa autentik.'],
        ['id' => 10, 'nama' => 'Japla Kopi Arabika Tepal (Drip Bag / Sachet) 12gr', 'kategori' => 'Makanan & Minuman', 'harga' => 15000, 'gambar' => 'kopi-tepal-japla', 'toko' => null, 'deskripsi' => 'Kopi Arabika asli Desa Tepal dengan proses natural dan roasting medium dalam kemasan praktis sekali seduh, menyajikan rasa kopi khas pegunungan Sumbawa.'],
        ['id' => 11, 'nama' => 'Permen Susu Kerbau Asli Sumbawa', 'kategori' => 'Kue & Jajanan Tradisional', 'harga' => 20000, 'gambar' => 'permen-susu', 'toko' => null, 'deskripsi' => 'Permen susu tradisional khas Sumbawa yang terbuat dari susu segar pilihan dengan tekstur kenyal, manis legit, dan gurih untuk camilan maupun buah tangan.'],
        ['id' => 12, 'nama' => 'Madu Caca Raw Honey Sumbawa 500gr', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 115000, 'gambar' => 'madu-caca', 'toko' => null, 'deskripsi' => 'Madu hutan mentah murni 100% asli tanpa campuran yang menjaga kandungan enzim alami dan nutrisi lengkap untuk membantu memelihara kesehatan serta daya tahan tubuh.'],
    ],

    'toko' => [
        1 => ['id' => 1, 'nama' => 'UD. Tina Tini Oleh-Oleh Sumbawa', 'jumlah' => 2, 'alamat' => 'Jl. Kartini No. 14, Sumbawa Besar, NTB', 'whatsapp' => '6281234561001', 'deskripsi' => 'Produsen resmi kue tradisional Manjareal Sasopo Ate dan aneka jajanan khas Sumbawa dengan resep warisan turun-temurun.'],
        2 => ['id' => 2, 'nama' => 'Minyak Sumbawa & Herbal Nusantara', 'jumlah' => 2, 'alamat' => 'Jl. Cenderawasih No. 7, Sumbawa Besar, NTB 84311', 'whatsapp' => '6281234561002', 'deskripsi' => 'Menyediakan minyak sumbawa asli cap Menjangan dan produk herbal tradisional khas Kabupaten Sumbawa yang sudah dikenal luas khasiatnya.'],
        3 => ['id' => 3, 'nama' => 'Galeri Tenun Kre Alang Sumbawa', 'jumlah' => 2, 'alamat' => 'Jl. Hasanuddin No. 22, Sumbawa Besar, NTB', 'whatsapp' => '6281234561003', 'deskripsi' => 'Pusat kerajinan tangan dan kain tenun tradisional khas Sumbawa bermotif klasik. Setiap helai kain ditenun manual oleh perajin lokal.'],
        4 => ['id' => 4, 'nama' => 'Berkah Madu Hutan Sumbawa', 'jumlah' => 2, 'alamat' => 'Jl. Garuda No. 12, Kec. Alas, Kab. Sumbawa', 'whatsapp' => '6281234561004', 'deskripsi' => 'Menyediakan madu hutan sumbawa murni mentah tanpa pasteurisasi langsung dari pemanen lokal Kecamatan Alas. Dijamin asli dan berkualitas.'],
        5 => ['id' => 5, 'nama' => 'Susu Kuda Liar Sumbawa Original', 'jumlah' => 2, 'alamat' => 'Jl. Diponegoro No. 45, Sumbawa Besar, NTB', 'whatsapp' => '6281234561005', 'deskripsi' => 'Pusat penjualan susu kuda liar asli Sumbawa hasil fermentasi alami dari peternakan lokal Moyo Utara yang terjaga kebersihannya.'],
        6 => ['id' => 6, 'nama' => 'Arti Madu & Sari Alam Sumbawa', 'jumlah' => 2, 'alamat' => 'Seketeng, Kec. Sumbawa, Kabupaten Sumbawa, NTB', 'whatsapp' => '6281234561006', 'deskripsi' => 'Toko oleh-oleh resmi yang menyediakan madu hutan lebah Apis dorsata, royal jelly, dan olahan hasil hutan alami khas Sumbawa.'],
    ],
];
