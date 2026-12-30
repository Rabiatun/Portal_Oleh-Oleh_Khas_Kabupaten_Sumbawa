<?php

namespace Tests\Feature;

use Tests\TestCase;

class DeskripsiProdukBahasaTest extends TestCase
{
    public function test_deskripsi_produk_mengikuti_bahasa_aktif(): void
    {
        // Bahasa default (id): deskripsi Indonesia tampil, versi Inggris tidak.
        $id = $this->get('/katalog')->getContent();
        $this->assertStringContainsString('Kue kacang khas Sumbawa', $id);
        $this->assertStringNotContainsString('signature Sumbawan peanut cake', $id);

        // Halaman detail produk juga memakai deskripsi Indonesia.
        $detailId = $this->get('/produk/1')->getContent();
        $this->assertStringContainsString('Kue kacang khas Sumbawa', $detailId);

        // Setelah toggle ke EN, deskripsi berganti ke Inggris ...
        $this->get('/lang/en');
        $en = $this->get('/katalog')->getContent();
        $this->assertStringContainsString('signature Sumbawan peanut cake', $en);
        $this->assertStringNotContainsString('Kue kacang khas Sumbawa', $en);

        // ... nama produk tetap ditampilkan dalam bahasa aslinya ...
        $this->assertStringContainsString('Manjareal Sasopo Ate', $en);

        // ... dan halaman detail produk ikut berganti deskripsi.
        $detailEn = $this->get('/produk/1')->getContent();
        $this->assertStringContainsString('signature Sumbawan peanut cake', $detailEn);
        $this->assertStringNotContainsString('Kue kacang khas Sumbawa', $detailEn);
    }
}

