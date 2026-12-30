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
        ['id' => 1, 'nama' => 'Manjareal Sasopo Ate (Kemasan Kotak)', 'kategori' => 'Kue & Jajanan Tradisional', 'harga' => 35000, 'gambar' => 'manjareal-kotak', 'toko' => 'UD. Tina Tini Oleh-Oleh Sumbawa', 'deskripsi' => 'Kue kacang khas Sumbawa bercita rasa manis dan gurih yang dibungkus daun lontar kering berbentuk bunga. Dikemas dalam kotak elegan sehingga praktis dijadikan buah tangan.', 'deskripsi_en' => 'A signature Sumbawan peanut cake with a sweet, savoury taste, wrapped in dried lontar leaves shaped like a blossom. It comes in an elegant box, making it a practical souvenir to take home.'],
        ['id' => 2, 'nama' => 'Minyak Sumbawa Asli Cap Menjangan 140ml', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 50000, 'gambar' => 'minyak-menjangan', 'toko' => 'Minyak Sumbawa & Herbal Nusantara', 'deskripsi' => 'Minyak gosok herbal tradisional warisan Sumbawa yang diracik dari rempah pilihan untuk membantu meredakan pegal linu, salah urat, masuk angin, dan luka ringan.', 'deskripsi_en' => 'A traditional herbal massage oil passed down through generations in Sumbawa, blended from selected spices to help relieve aches, sprains, colds, and minor wounds.'],
        ['id' => 3, 'nama' => 'Madu Hutan Sumbawa Shihhah 500gr', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 110000, 'gambar' => 'madu-shihhah', 'toko' => 'Berkah Madu Hutan Sumbawa', 'deskripsi' => 'Madu hutan mentah murni tanpa proses pasteurisasi yang dipanen langsung dari pedalaman hutan Kecamatan Alas, Sumbawa, menjaga keutuhan enzim alami dan khasiatnya.', 'deskripsi_en' => 'Pure raw forest honey harvested straight from the depths of Alas subdistrict forest in Sumbawa. Left unpasteurised, it keeps its natural enzymes and benefits intact.'],
        ['id' => 4, 'nama' => 'Madu Hutan Asli Sumbawa Super 200gr', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 65000, 'gambar' => 'madu-super', 'toko' => 'Arti Madu & Sari Alam Sumbawa', 'deskripsi' => 'Madu hutan murni dari lebah liar Apis dorsata Sumbawa yang kaya akan propolis, royal jelly, dan bee pollen untuk membantu menjaga daya tahan tubuh sehari-hari.', 'deskripsi_en' => "Pure forest honey from Sumbawa's wild Apis dorsata bees, rich in propolis, royal jelly, and bee pollen to help maintain the body's daily resilience."],
        ['id' => 5, 'nama' => 'Susu Kuda Liar Asli Sumbawa 500ml', 'kategori' => 'Makanan & Minuman', 'harga' => 75000, 'gambar' => 'susu-kuda-liar', 'toko' => 'Susu Kuda Liar Sumbawa Original', 'deskripsi' => 'Susu kuda liar murni dari peternakan Moyo Utara yang difermentasi secara alami, dikenal luas berkhasiat untuk membantu memulihkan stamina dan menjaga kesehatan tubuh.', 'deskripsi_en' => 'Pure horse milk from Moyo Utara ranches, naturally fermented and widely known for helping restore stamina and maintain overall health.'],
        ['id' => 6, 'nama' => 'Manjareal Raja Rasa (Standing Pouch)', 'kategori' => 'Kue & Jajanan Tradisional', 'harga' => 25000, 'gambar' => 'manjareal-raja-rasa', 'toko' => 'UD. Tina Tini Oleh-Oleh Sumbawa', 'deskripsi' => 'Kue kacang tradisional Sumbawa dengan tekstur lembut yang berpadu rasa manis legit dan gurih, dikemas dalam standing pouch modern yang praktis untuk camilan keluarga.', 'deskripsi_en' => 'A traditional Sumbawan peanut cake with a soft texture blending richly sweet and savoury flavours, packed in a modern standing pouch that is handy for a family snack.'],
        ['id' => 7, 'nama' => 'Kain Tenun Kre Alang Motif Bintang', 'kategori' => 'Kerajinan & Tekstil', 'harga' => 700000, 'gambar' => 'kre-alang-bintang', 'toko' => 'Galeri Tenun Kre Alang Sumbawa', 'deskripsi' => 'Kain tenun ikat tradisional khas Sumbawa dengan perpaduan warna ungu elegan dan benang keemasan bermotif geometris bintang, ditenun secara manual oleh perajin lokal.', 'deskripsi_en' => 'A traditional Sumbawan ikat handwoven cloth pairing elegant purple with gold threads in a geometric star motif, woven manually by local artisans.'],
        ['id' => 8, 'nama' => 'Kain Tenun Kre Alang Motif Kemang Satange', 'kategori' => 'Kerajinan & Tekstil', 'harga' => 1150000, 'gambar' => 'kre-alang-kemang-satange', 'toko' => 'Galeri Tenun Kre Alang Sumbawa', 'deskripsi' => 'Kain tenun songket khas Sumbawa berwarna merah marun berhias motif klasik Kemang Satange berwarna emas, memberikan kesan mewah untuk busana adat maupun acara formal.', 'deskripsi_en' => 'A Sumbawan songket handwoven cloth in maroon adorned with the classic gold Kemang Satange motif, giving a luxurious feel for traditional attire and formal occasions.'],
        ['id' => 9, 'nama' => 'Kopi Bubuk Organik Tepal Sumbawa (Robusta)', 'kategori' => 'Makanan & Minuman', 'harga' => 45000, 'gambar' => 'kopi-tepal-robusta', 'toko' => null, 'deskripsi' => 'Kopi bubuk murni jenis Robusta organik yang ditanam dan diolah langsung oleh petani dataran tinggi Desa Tepal, Sumbawa, menghadirkan aroma kuat dan cita rasa autentik.', 'deskripsi_en' => 'Pure organic Robusta ground coffee grown and processed by highland farmers of Tepal village in Sumbawa, delivering a strong aroma and an authentic character.'],
        ['id' => 10, 'nama' => 'Japla Kopi Arabika Tepal (Drip Bag / Sachet) 12gr', 'kategori' => 'Makanan & Minuman', 'harga' => 15000, 'gambar' => 'kopi-tepal-japla', 'toko' => null, 'deskripsi' => 'Kopi Arabika asli Desa Tepal dengan proses natural dan roasting medium dalam kemasan praktis sekali seduh, menyajikan rasa kopi khas pegunungan Sumbawa.', 'deskripsi_en' => 'Arabica coffee from Tepal village, naturally processed and medium roasted in a convenient single-brew drip bag, capturing the taste of Sumbawa highland coffee.'],
        ['id' => 11, 'nama' => 'Permen Susu Kerbau Asli Sumbawa', 'kategori' => 'Kue & Jajanan Tradisional', 'harga' => 20000, 'gambar' => 'permen-susu', 'toko' => null, 'deskripsi' => 'Permen susu tradisional khas Sumbawa yang terbuat dari susu segar pilihan dengan tekstur kenyal, manis legit, dan gurih untuk camilan maupun buah tangan.', 'deskripsi_en' => 'A traditional Sumbawan milk candy made from selected fresh milk, chewy and richly sweet with a savoury finish, enjoyable both as a treat and as a souvenir.'],
        ['id' => 12, 'nama' => 'Madu Caca Raw Honey Sumbawa 500gr', 'kategori' => 'Obat Tradisional & Herbal', 'harga' => 115000, 'gambar' => 'madu-caca', 'toko' => null, 'deskripsi' => 'Madu hutan mentah murni 100% asli tanpa campuran yang menjaga kandungan enzim alami dan nutrisi lengkap untuk membantu memelihara kesehatan serta daya tahan tubuh.', 'deskripsi_en' => '100% pure raw forest honey with no admixture, keeping its natural enzymes and complete nutrients to help maintain health and physical resilience.'],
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

