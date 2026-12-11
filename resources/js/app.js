import './bootstrap';

/**
 * Pratinjau foto bukti pada formulir pengaduan.
 * Elemen: [data-foto-input], [data-foto-preview], [data-foto-dropzone], [data-foto-hapus], [data-foto-nama]
 */
document.querySelectorAll('[data-foto-input]').forEach((input) => {
    const form = input.closest('form');
    const preview = form.querySelector('[data-foto-preview]');
    const dropzone = form.querySelector('[data-foto-dropzone]');
    const img = preview?.querySelector('img');
    const nama = form.querySelector('[data-foto-nama]');
    const MAKS = 2 * 1024 * 1024;

    const reset = () => {
        input.value = '';
        preview.classList.add('hidden');
        dropzone.classList.remove('hidden');
    };

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return reset();
        if (file.size > MAKS) {
            alert('Ukuran foto melebihi 2 MB. Silakan pilih foto lain.');
            return reset();
        }
        img.src = URL.createObjectURL(file);
        nama.textContent = `${file.name} · ${(file.size / 1024).toFixed(0)} KB`;
        preview.classList.remove('hidden');
        dropzone.classList.add('hidden');
    });

    form.querySelector('[data-foto-hapus]')?.addEventListener('click', reset);
});

/** Tombol cetak (halaman laporan) */
document.querySelectorAll('[data-print]').forEach((btn) => btn.addEventListener('click', () => window.print()));
