const q = (s, root = document) => root.querySelector(s);
const qa = (s, root = document) => [...root.querySelectorAll(s)];
const info = (teks) => {
    const el = q('[data-info]');
    el.textContent = teks;
    el.classList.remove('hidden');
};

/* Sidebar di HP */
const sidebar = q('#sidebar');
if (sidebar) {
    const aturSidebar = (buka) => {
        sidebar.classList.toggle('invisible', !buka);
        sidebar.classList.toggle('-translate-x-full', !buka);
        q('div[data-sidebar-tutup]').classList.toggle('hidden', !buka);
        q('[data-sidebar-buka]').setAttribute('aria-expanded', String(buka));
    };
    q('[data-sidebar-buka]').addEventListener('click', () => aturSidebar(true));
    q('div[data-sidebar-tutup]').addEventListener('click', () => aturSidebar(false));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && aturSidebar(false));
}

/* Produk Saya: cari, filter status, hapus */
const daftar = q('[data-daftar-produk]');
if (daftar) {
    const cari = q('[data-cari]', daftar);
    let status = 'Semua';
    let target = null;
    const saring = () => {
        const kata = cari.value.trim().toLowerCase();
        let tampil = 0;
        qa('[data-baris]', daftar).forEach((b) => {
            const cocok = (status === 'Semua' || b.dataset.status === status) && b.dataset.nama.toLowerCase().includes(kata);
            b.classList.toggle('hidden', !cocok);
            tampil += cocok;
        });
        q('[data-kosong]', daftar).classList.toggle('hidden', tampil > 0);
    };
    cari.addEventListener('input', saring);
    daftar.addEventListener('click', (e) => {
        const f = e.target.closest('[data-status-filter]');
        if (f) {
            status = f.dataset.statusFilter;
            qa('[data-status-filter]', daftar).forEach((b) => b.setAttribute('aria-pressed', String(b === f)));
            saring();
        }
        const h = e.target.closest('[data-hapus]');
        if (h) {
            target = h.closest('[data-baris]');
            q('[data-hapus-nama]').textContent = target.dataset.nama;
            q('#modal-hapus').showModal();
        }
    });
    q('[data-hapus-ya]').addEventListener('click', () => {
        target?.remove();
        q('#modal-hapus').close();
        saring();
        info('Produk hilang dari tampilan saja. Hapus permanen aktif setelah tahap backend.');
    });
}

/* Form tambah / edit produk */
const form = q('[data-form-produk]');
if (form) {
    const input = q('[data-foto]', form);
    const preview = q('[data-preview]', form);
    const zona = q('[data-dropzone]', form);
    let baru = [];
    const jumlahLama = () => qa('[data-foto-lama]', preview).length;

    const render = () => {
        const dt = new DataTransfer();
        baru.forEach((b) => dt.items.add(b.file));
        input.files = dt.files;
        qa('[data-foto-baru]', preview).forEach((el) => el.remove());
        baru.forEach((b) => {
            const li = document.createElement('li');
            li.dataset.fotoBaru = '';
            li.className = 'relative';
            const img = document.createElement('img');
            img.src = b.url;
            img.alt = b.file.name;
            img.className = 'aspect-square w-full rounded-xl object-cover';
            const x = document.createElement('button');
            x.type = 'button';
            x.textContent = '×';
            x.setAttribute('aria-label', `Hapus ${b.file.name}`);
            x.className = 'absolute right-1 top-1 grid size-7 place-items-center rounded-full bg-black/60 text-white';
            x.addEventListener('click', () => {
                URL.revokeObjectURL(b.url);
                baru = baru.filter((o) => o !== b);
                render();
            });
            li.append(img, x);
            preview.append(li);
        });
    };
    const tambah = (files) => {
        const pesan = [];
        for (const file of files) {
            if (!/\.(jpe?g|png|webp)$/i.test(file.name)) pesan.push(`${file.name}: format harus JPG, PNG, atau WEBP.`);
            else if (file.size > 5 * 1024 * 1024) pesan.push(`${file.name}: ukuran lebih dari 5 MB.`);
            else if (jumlahLama() + baru.length >= 5) { pesan.push('Maksimal 5 foto.'); break; }
            else baru.push({ file, url: URL.createObjectURL(file) });
        }
        render();
        if (pesan.length) info(pesan.join(' '));
        else q('[data-info]').classList.add('hidden');
    };

    input.addEventListener('change', () => tambah([...input.files]));
    zona.addEventListener('dragover', (e) => { e.preventDefault(); zona.dataset.aktif = ''; });
    zona.addEventListener('dragleave', () => delete zona.dataset.aktif);
    zona.addEventListener('drop', (e) => {
        e.preventDefault();
        delete zona.dataset.aktif;
        tambah([...e.dataTransfer.files]);
    });
    preview.addEventListener('click', (e) => e.target.closest('[data-hapus-foto-lama]')?.closest('li').remove());

    const desk = form.elements.deskripsi;
    const hitung = () => { q('[data-hitung]', form).textContent = desk.value.length; };
    desk.addEventListener('input', hitung);
    hitung();

    // Ganti dengan submit asli saat backend sudah tersambung.
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const draf = e.submitter?.value === 'Draf';
        if (draf && !form.elements.nama.value.trim()) return info('Isi nama produk dulu untuk menyimpan draf.');
        if (!draf && jumlahLama() + baru.length === 0) return info('Tambahkan minimal 1 foto untuk mempublikasikan produk.');
        info(`Tampilan sudah siap. ${draf ? 'Simpan draf' : 'Publikasi'} akan aktif setelah tahap backend.`);
    });
}

/* Titik lokasi */
q('[data-pakai-titik]')?.addEventListener('click', () => {
    const m = q('[data-koordinat]').value.trim().match(/^(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)$/);
    const sah = m && Math.abs(m[1]) <= 90 && Math.abs(m[2]) <= 180;
    q('[data-koordinat-error]').classList.toggle('hidden', !!sah);
    if (!sah) return;
    q('input[name=lat]').value = m[1];
    q('input[name=lng]').value = m[2];
    q('[data-label-titik]').textContent = `${m[1]}, ${m[2]}`;
    q('#modal-titik').close();
});
