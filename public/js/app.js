/* PinjamBuku.id — interaksi tampilan (tanpa build tool / npm) */
(() => {
    'use strict';

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    window.PB = window.PB || {};
    PB.esc = esc;

    /* ---------- Kalender (Flatpickr) untuk semua input tanggal ---------- */
    function pasangTanggal(akar) {
        if (!window.flatpickr) return;
        akar.querySelectorAll('input[type=date]:not(.flatpickr-input)').forEach(input => {
            const terkunci = input.readOnly;
            const opsi = {
                locale: 'id',
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd-m-Y',
                allowInput: false,
                disableMobile: true,
                clickOpens: !terkunci,
                onReady(_, __, fp) {
                    if (terkunci) { fp.altInput.classList.add('input-terkunci'); return; }
                    const kaki = document.createElement('div');
                    kaki.className = 'fp-footer';
                    kaki.innerHTML = '<button type="button" class="hapus">Hapus</button><button type="button" class="hari-ini">Hari ini</button>';
                    kaki.querySelector('.hapus').addEventListener('click', () => { fp.clear(); fp.close(); });
                    kaki.querySelector('.hari-ini').addEventListener('click', () => { fp.setDate(new Date(), true); fp.close(); });
                    fp.calendarContainer.appendChild(kaki);
                },
                onChange(_, __, fp) { fp.input.dispatchEvent(new Event('change', { bubbles: true })); },
            };
            if (input.max) opsi.maxDate = input.max;
            if (input.min) opsi.minDate = input.min;
            input.type = 'text';
            const fp = flatpickr(input, opsi);
            fp.altInput.placeholder = input.placeholder || 'Pilih tanggal';
            if (input.classList.contains('is-invalid')) fp.altInput.classList.add('is-invalid');
            // ikon kalender
            if (!input.parentElement.classList.contains('input-tanggal')) {
                const wrap = document.createElement('div');
                wrap.className = 'input-tanggal';
                fp.altInput.parentNode.insertBefore(wrap, fp.altInput);
                wrap.appendChild(fp.altInput);
                wrap.insertAdjacentHTML('beforeend', '<i class="bi bi-calendar3"></i>');
            }
        });
    }
    PB.pasangTanggal = pasangTanggal;

    /* ---------- Dropdown dengan pencarian (Tom Select) ---------- */
    function pasangSelect(akar) {
        if (!window.TomSelect) return;
        akar.querySelectorAll('select[data-ts]:not(.tomselected)').forEach(sel => {
            const jamak = sel.multiple;
            const formFilter = sel.closest('form[data-filter]');
            let berubah = false;
            const ts = new TomSelect(sel, {
                plugins: jamak ? ['checkbox_options', 'dropdown_input'] : ['dropdown_input'],
                maxOptions: null,
                hideSelected: false,
                closeAfterSelect: !jamak,
                allowEmptyOption: true,
                placeholder: sel.dataset.placeholder || (jamak ? 'Semua' : '- Pilih -'),
                render: {
                    no_results: () => '<div class="no-results px-3 py-2 text-muted small">Tidak ditemukan</div>',
                    item: (data, e) => '<div>' + e(data.text) + '</div>',
                },
                onInitialize() {
                    const self = this;
                    const cari = self.dropdown.querySelector('.dropdown-input');
                    if (cari) cari.placeholder = sel.dataset.cari || 'Cari...';
                    if (!jamak) return;
                    // Baris "Pilih semua"
                    const semua = document.createElement('label');
                    semua.className = 'ts-pilih-semua';
                    semua.innerHTML = '<input type="checkbox"> Pilih semua';
                    const cek = semua.querySelector('input');
                    semua.addEventListener('mousedown', e => e.preventDefault());
                    semua.addEventListener('click', e => {
                        e.preventDefault();
                        const pilihSemua = !cek.checked;
                        if (pilihSemua) self.setValue(Object.keys(self.options)); else self.clear();
                        berubah = true;
                    });
                    self.dropdown_content.parentNode.insertBefore(semua, self.dropdown_content);
                    self.on('change', () => {
                        const n = Object.keys(self.options).length;
                        cek.checked = n > 0 && self.items.length === n;
                        cek.indeterminate = self.items.length > 0 && self.items.length < n;
                    });
                    self.trigger('change');
                    // Kaki: Hapus pilihan | Selesai
                    const kaki = document.createElement('div');
                    kaki.className = 'ts-footer';
                    kaki.innerHTML = '<button type="button" class="hapus">Hapus pilihan</button><button type="button" class="selesai">Selesai</button>';
                    kaki.addEventListener('mousedown', e => e.preventDefault());
                    kaki.querySelector('.hapus').addEventListener('click', () => { self.clear(); berubah = true; });
                    kaki.querySelector('.selesai').addEventListener('click', () => { self.close(); self.blur(); });
                    self.dropdown.appendChild(kaki);
                },
                onChange() { berubah = true; if (!jamak && formFilter) formFilter.requestSubmit(); },
                onDropdownClose() { if (jamak && berubah && formFilter) formFilter.requestSubmit(); berubah = false; },
            });
            // Gaya kotak diatur oleh .ts-control, bukan kelas Bootstrap di pembungkus
            ts.wrapper.classList.remove('form-select', 'form-control');
            // Tampilan ringkas untuk pilihan jamak: tampilkan jumlah jika > 2
            if (jamak) {
                const ringkas = () => {
                    const items = ts.control.querySelectorAll('.item');
                    items.forEach((el, i) => el.style.display = (ts.items.length > 2 && i > 0) ? 'none' : '');
                    let info = ts.control.querySelector('.ts-lagi');
                    if (ts.items.length > 2) {
                        if (!info) { info = document.createElement('span'); info.className = 'ts-lagi small text-muted ms-1'; ts.control.insertBefore(info, ts.control_input); }
                        info.textContent = '+' + (ts.items.length - 1) + ' lainnya';
                    } else if (info) info.remove();
                };
                ts.on('change', ringkas); ringkas();
            }
        });
    }
    PB.pasangSelect = pasangSelect;

    /* ---------- Konfirmasi dengan modal (pengganti confirm bawaan) ---------- */
    const modalKonfirmasi = document.getElementById('modal-konfirmasi');
    let formMenunggu = null;
    document.addEventListener('submit', e => {
        const f = e.target;
        if (!f.matches('form[data-konfirmasi]') || f.dataset.dikonfirmasi === '1') return;
        e.preventDefault();
        if (!modalKonfirmasi) { if (confirm(f.dataset.konfirmasi)) { f.dataset.dikonfirmasi = '1'; f.submit(); } return; }
        formMenunggu = f;
        modalKonfirmasi.querySelector('.pesan').textContent = f.dataset.konfirmasi;
        const tombol = modalKonfirmasi.querySelector('.ya');
        const bahaya = f.querySelector('input[name=_method][value=DELETE]');
        tombol.className = 'btn ya ' + (bahaya ? 'btn-danger' : 'btn-primary');
        tombol.textContent = bahaya ? 'Ya, hapus' : 'Ya, lanjutkan';
        bootstrap.Modal.getOrCreateInstance(modalKonfirmasi).show();
    }, true);
    if (modalKonfirmasi) {
        modalKonfirmasi.querySelector('.ya').addEventListener('click', () => {
            if (!formMenunggu) return;
            formMenunggu.dataset.dikonfirmasi = '1';
            formMenunggu.submit();
        });
    }

    /* ---------- Form tambah/ubah di dalam modal ---------- */
    const modalForm = document.getElementById('modal-form');
    async function bukaModal(url, ukuran) {
        if (!modalForm) { location.href = url; return; }
        const u = new URL(url, location.href);
        if (u.origin !== location.origin) return;
        const dialog = modalForm.querySelector('.modal-dialog');
        dialog.className = 'modal-dialog modal-dialog-centered modal-dialog-scrollable ' + (ukuran ? 'modal-' + ukuran : '');
        const isi = modalForm.querySelector('.modal-content');
        isi.innerHTML = '<div class="modal-memuat"><div class="spinner-border text-primary" role="status"></div><div class="mt-2">Memuat formulir...</div></div>';
        bootstrap.Modal.getOrCreateInstance(modalForm).show();
        try {
            const r = await fetch(u, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } });
            if (!r.ok) throw new Error(r.status);
            isi.innerHTML = await r.text();
            pasangTanggal(isi); pasangSelect(isi); pasangKunciSimpan(isi);
            const pertama = isi.querySelector('.is-invalid, input:not([type=hidden]):not([readonly]), select, textarea');
            if (pertama) setTimeout(() => pertama.focus(), 200);
        } catch (err) {
            isi.innerHTML = '<div class="modal-body text-center py-5"><i class="bi bi-exclamation-circle fs-1 text-danger"></i><p class="mt-2">Formulir gagal dimuat. Muat ulang halaman lalu coba lagi.</p><button class="btn btn-light" data-bs-dismiss="modal">Tutup</button></div>';
        }
    }
    PB.bukaModal = bukaModal;
    document.addEventListener('click', e => {
        const a = e.target.closest('[data-modal-url]');
        if (!a) return;
        e.preventDefault();
        bukaModal(a.dataset.modalUrl, a.dataset.modalUkuran);
    });

    /* ---------- Tombol Simpan terkunci sampai form lengkap ----------
       Pakai: tambahkan atribut data-kunci-simpan pada <form>.
       Syarat diambil dari atribut input: required, type="email", min, max, minlength, pattern,
       data-pesan (pesan untuk pattern), data-maks-mb (ukuran file maksimal). */
    function namaKolom(el) {
        const label = (el.id && el.form.querySelector('label[for="' + el.id + '"]'))
            || el.closest('.mb-3, .mb-1, [class*="col-"]')?.querySelector('.form-label');
        return label ? label.textContent.replace(/\(.*?\)/g, '').trim() : el.name;
    }
    function pesanKolom(el) {
        const v = el.validity, nama = namaKolom(el);
        if (v.valueMissing) return nama + ' wajib diisi';
        if (v.customError) return el.validationMessage;
        if (v.typeMismatch) return nama + ' formatnya belum benar';
        if (v.patternMismatch) return el.dataset.pesan || nama + ' formatnya belum benar';
        if (v.tooShort) return nama + ' minimal ' + el.minLength + ' karakter';
        if (v.rangeUnderflow) return nama + ' minimal ' + el.min;
        if (v.rangeOverflow) return nama + ' maksimal ' + el.max;
        if (v.badInput || v.stepMismatch) return nama + ' harus berupa angka bulat';
        return nama + ' belum benar';
    }
    function tombolSimpan(form) {
        return form.querySelector('.form-actions button:not([type="button"])');
    }
    function cekKunciSimpan(form) {
        const tombol = tombolSimpan(form);
        if (!tombol) return;
        const sandi = form.querySelector('[name="password"]');
        const ulang = form.querySelector('[name="password_confirmation"]');
        if (sandi && ulang) ulang.setCustomValidity(sandi.value !== ulang.value ? 'Ulangi kata sandi belum sama' : '');
        form.querySelectorAll('input[type="file"][data-maks-mb]').forEach(f => {
            const terlalu = [...f.files].some(x => x.size > f.dataset.maksMb * 1024 * 1024);
            f.setCustomValidity(terlalu ? namaKolom(f) + ' maksimal ' + f.dataset.maksMb + ' MB' : '');
        });
        const kurang = [...form.elements]
            .filter(el => el.willValidate && !el.checkValidity())
            .map(pesanKolom);
        tombol.disabled = kurang.length > 0;
        let info = form.querySelector('.syarat-simpan');
        if (!info) {
            info = document.createElement('div');
            info.className = 'syarat-simpan small text-muted mt-3';
            form.querySelector('.form-actions').before(info);
        }
        info.innerHTML = kurang.length
            ? '<i class="bi bi-info-circle me-1"></i> Belum bisa disimpan: ' + kurang.map(esc).join(', ') + '.'
            : '';
    }
    function pasangKunciSimpan(root) {
        root.querySelectorAll('form[data-kunci-simpan]').forEach(cekKunciSimpan);
    }
    PB.cekKunciSimpan = cekKunciSimpan;
    ['input', 'change'].forEach(jenis => document.addEventListener(jenis, e => {
        const f = e.target.closest?.('form[data-kunci-simpan]');
        if (f) cekKunciSimpan(f);
    }));
    document.addEventListener('submit', e => {
        const f = e.target.closest('form[data-kunci-simpan]');
        if (!f) return;
        cekKunciSimpan(f);
        const tombol = tombolSimpan(f);
        if (tombol && tombol.disabled) e.preventDefault();
    }, true);

    /* ---------- Filter langsung (tanpa reload halaman) ----------
       Mengetik di kolom cari -> hasil diperbarui otomatis (jeda 400 ms).
       Enter, dropdown, tanggal -> langsung diperbarui.
       Reset filter -> semua kolom dikosongkan, juga tanpa reload. */
    let permintaanFilter = null;
    async function muatFilter(form, url, gantiForm) {
        if (permintaanFilter) permintaanFilter.abort();
        const ctrl = permintaanFilter = new AbortController();
        const hasilLama = [];
        for (let el = form.nextElementSibling; el; el = el.nextElementSibling) hasilLama.push(el);
        hasilLama.forEach(el => el.classList.add('filter-memuat'));
        try {
            const r = await fetch(url, { signal: ctrl.signal, headers: { 'Accept': 'text/html' } });
            // Redirect (mis. validasi gagal) atau error -> pakai cara biasa
            if (!r.ok || r.redirected) { location.href = r.ok ? r.url : url; return; }
            const doc = new DOMParser().parseFromString(await r.text(), 'text/html');
            const formBaru = doc.querySelector('form[data-filter]');
            if (!formBaru) { location.href = url; return; }
            const induk = form.parentNode;
            // Ganti semua konten setelah kartu filter (tabel, jumlah, paginasi)
            hasilLama.forEach(el => el.remove());
            const hasilBaru = [];
            for (let el = formBaru.nextElementSibling; el; el = el.nextElementSibling) hasilBaru.push(el);
            hasilBaru.forEach(el => induk.appendChild(document.adoptNode(el)));
            if (gantiForm) {
                form.replaceWith(document.adoptNode(formBaru));
                pasangTanggal(formBaru); pasangSelect(formBaru);
            } else {
                // Form tetap (fokus & ketikan tidak hilang), cukup perbarui tombol reset
                form.querySelector('[data-reset]').replaceWith(document.adoptNode(formBaru.querySelector('[data-reset]')));
            }
            hasilBaru.forEach(el => { pasangTanggal(el); pasangSelect(el); });
            history.replaceState(null, '', r.url);
        } catch (err) {
            if (err.name !== 'AbortError') location.href = url;
        } finally {
            if (permintaanFilter === ctrl) permintaanFilter = null;
        }
    }
    const urlFilter = form => {
        const u = new URL(form.action || location.href, location.href);
        u.search = new URLSearchParams(new FormData(form)).toString();
        return u.href;
    };
    const jedaKetik = new WeakMap();
    document.addEventListener('submit', e => {
        const form = e.target;
        if (!form.matches('form[data-filter]')) return;
        e.preventDefault();
        clearTimeout(jedaKetik.get(form));
        muatFilter(form, urlFilter(form), false);
    });
    document.addEventListener('input', e => {
        const input = e.target;
        const form = input.closest('form[data-filter]');
        if (!form || e.isComposing || !input.matches('input[type=search], input[type=text]:not(.flatpickr-input):not([readonly])')) return;
        if (input.closest('.ts-wrapper, .ts-dropdown')) return; // kolom cari di dalam dropdown
        clearTimeout(jedaKetik.get(form));
        jedaKetik.set(form, setTimeout(() => muatFilter(form, urlFilter(form), false), 400));
    });
    document.addEventListener('click', e => {
        const a = e.target.closest('form[data-filter] [data-reset]');
        if (!a) return;
        e.preventDefault();
        if (a.classList.contains('disabled')) return;
        const form = a.closest('form[data-filter]');
        clearTimeout(jedaKetik.get(form));
        muatFilter(form, a.href, true);
    });

    /* ---------- Lain-lain ---------- */
    document.addEventListener('change', e => {
        if (e.target.matches('[data-pilih-semua]')) {
            document.querySelectorAll(e.target.dataset.pilihSemua).forEach(c => c.checked = e.target.checked);
        }
    });
    document.querySelectorAll('[data-intip]').forEach(btn => btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.intip);
        const lihat = input.type === 'password';
        input.type = lihat ? 'text' : 'password';
        btn.innerHTML = lihat ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        btn.setAttribute('aria-label', lihat ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    }));

    pasangTanggal(document);
    pasangSelect(document);
    pasangKunciSimpan(document);
    if (window.PB_BUKA_MODAL) bukaModal(window.PB_BUKA_MODAL.url, window.PB_BUKA_MODAL.ukuran);
})();
