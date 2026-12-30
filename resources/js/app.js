const $ = (s, root = document) => root.querySelector(s);
const $$ = (s, root = document) => [...root.querySelectorAll(s)];

/* Menu mobile */
const menuBtn = $('[data-menu-toggle]');
menuBtn?.addEventListener('click', () => {
    const hidden = $('#menu-mobile').classList.toggle('hidden');
    menuBtn.setAttribute('aria-expanded', String(!hidden));
});

/* Simpan / favorit (localStorage, kunci: tersimpan:produk dan tersimpan:toko) */
const bacaTersimpan = (tipe) => {
    try {
        const v = JSON.parse(localStorage.getItem(`tersimpan:${tipe}`));
        return Array.isArray(v) ? v : [];
    } catch { return []; }
};
const tandai = (btn) => {
    const aktif = bacaTersimpan(btn.dataset.tipe).includes(btn.dataset.id);
    btn.setAttribute('aria-pressed', String(aktif));
};
$$('[data-simpan]').forEach(tandai);

/* Modal */
const isiDetail = (card) => {
    const modal = $('#modal-detail');
    const d = card.dataset;
    $$('[data-isi]', modal).forEach((el) => { el.textContent = d[el.dataset.isi] || '-'; });
    const img = $('[data-isi-gambar]', modal);
    img.classList.toggle('hidden', !d.gambar);
    if (d.gambar) { img.src = d.gambar; img.alt = d.nama; }
    $('[data-baris-toko]', modal).classList.toggle('hidden', !d.toko);
    // Tombol ke halaman detail
    const linkDetail = $('[data-link-detail]', modal);
    if (linkDetail && d.linkDetail) {
        linkDetail.href = d.linkDetail;
        linkDetail.classList.remove('hidden');
    } else if (linkDetail) {
        linkDetail.classList.add('hidden');
    }
    modal.showModal();
};

document.addEventListener('click', (e) => {
    const simpan = e.target.closest('[data-simpan]');
    if (simpan) {
        const { tipe, id } = simpan.dataset;
        const list = bacaTersimpan(tipe);
        const baru = list.includes(id) ? list.filter((x) => x !== id) : [...list, id];
        try { localStorage.setItem(`tersimpan:${tipe}`, JSON.stringify(baru)); } catch {}
        $$('[data-simpan]').forEach(tandai);
        document.dispatchEvent(new Event('tersimpan:ubah'));
        return;
    }

    const detail = e.target.closest('[data-detail]');
    if (detail) return isiDetail(detail.closest('[data-card]'));

    const buka = e.target.closest('[data-modal-open]');
    if (buka) return $(`#${buka.dataset.modalOpen}`).showModal();

    if (e.target.closest('[data-modal-close]') || e.target.matches('dialog')) {
        e.target.closest('dialog').close();
    }
});

/* Pencarian + filter katalog (sisi klien, selama masih data dummy) */
const form = $('[data-filter]');
if (form) {
    const q = form.elements.q;
    const kat = form.elements.kategori; // tidak ada di halaman Toko
    const toko = form.dataset.filter === 'toko';
    const awal = new URLSearchParams(location.search);
    q.value = awal.get('q') ?? '';
    if (kat && [...kat.options].some((o) => o.value === awal.get('kategori'))) kat.value = awal.get('kategori');

    const saring = () => {
        const kata = q.value.trim().toLowerCase();
        let tampil = 0;
        $$(toko ? '[data-kartu-toko]' : '[data-produk]').forEach((card) => {
            const d = card.dataset;
            const cocok = (!kat?.value || d.kategori === kat.value)
                && (toko ? d.nama : `${d.nama} ${d.toko} ${d.kategori}`).toLowerCase().includes(kata);
            card.classList.toggle('hidden', !cocok);
            tampil += cocok;
        });
        $('[data-kosong]').classList.toggle('hidden', tampil > 0);
    };
    form.addEventListener('submit', (e) => { e.preventDefault(); saring(); });
    q.addEventListener('input', saring);
    kat?.addEventListener('change', saring);
    saring();
}

/* Halaman Tersimpan: tab Produk / Toko */
const halamanSimpan = $('[data-tersimpan]');
if (halamanSimpan) {
    const tabs = $$('[role=tab]', halamanSimpan);
    let aktif = location.hash === '#toko' ? 'toko' : 'produk';

    const render = () => {
        tabs.forEach((t) => t.setAttribute('aria-selected', String(t.dataset.tab === aktif)));
        $$('[data-panel]', halamanSimpan).forEach((panel) => {
            const tipe = panel.dataset.panel;
            const ids = bacaTersimpan(tipe);
            let jumlah = 0;
            $$('[data-card]', panel).forEach((card) => {
                const ada = ids.includes($('[data-simpan]', card).dataset.id);
                card.classList.toggle('hidden', !ada);
                jumlah += ada;
            });
            $('[data-kosong]', panel).classList.toggle('hidden', jumlah > 0);
            $(`[data-jumlah="${tipe}"]`, halamanSimpan).textContent = jumlah || '';
            panel.classList.toggle('hidden', tipe !== aktif);
        });
        $$('[data-simpan]').forEach(tandai);
    };

    tabs.forEach((t) => t.addEventListener('click', () => {
        aktif = t.dataset.tab;
        history.replaceState(null, '', `#${aktif}`);
        render();
    }));
    document.addEventListener('tersimpan:ubah', render);
    window.addEventListener('storage', render);
    render();
}

/* Halaman auth: lihat password, cek konfirmasi, cek ukuran file */
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-lihat-password]');
    if (!btn) return;
    const input = document.getElementById(btn.dataset.lihatPassword);
    const tampil = input.type === 'password';
    input.type = tampil ? 'text' : 'password';
    btn.setAttribute('aria-pressed', String(tampil));
    btn.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
});

$$('[data-form-demo]').forEach((f) => {
    const pass = f.elements.password;
    const ulang = f.elements.password_confirmation;
    const cekSama = () => ulang?.setCustomValidity(ulang.value && ulang.value !== pass.value ? 'Konfirmasi password tidak sama.' : '');
    f.addEventListener('input', () => {
        cekSama();
        $('[data-pesan]', f).classList.add('hidden');
    });
    f.addEventListener('change', (e) => {
        const el = e.target;
        if (!el.matches('[data-maks-mb]')) return;
        const terlaluBesar = el.files[0]?.size > el.dataset.maksMb * 1024 * 1024;
        el.setCustomValidity(terlaluBesar ? `Ukuran file maksimal ${el.dataset.maksMb} MB.` : '');
        el.reportValidity();
    });
    // Hapus handler ini saat backend sudah tersambung.
    f.addEventListener('submit', (e) => {
        e.preventDefault();
        const pesan = $('[data-pesan]', f);
        pesan.textContent = 'Tampilan sudah siap. Proses ini akan aktif setelah tahap backend.';
        pesan.classList.remove('hidden');
    });
});

/* Panel toko */
import './panel-toko.js';
