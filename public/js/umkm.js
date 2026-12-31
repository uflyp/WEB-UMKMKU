/**
 * UMKMKU - Interaksi ringan tanpa npm/build tool.
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Update total & link WhatsApp otomatis di halaman detail produk
    const checkoutBox = document.getElementById('checkout-box');
    const jumlahInput = document.getElementById('jumlah-pesanan');
    const estimasiTotal = document.getElementById('estimasi-total');
    const btnPesanWa = document.getElementById('btn-pesan-wa');
    const teksInstruksi = document.getElementById('teks-instruksi');

    if (checkoutBox && btnPesanWa) {
        const wa = checkoutBox.dataset.wa;
        const nama = checkoutBox.dataset.nama;
        const toko = checkoutBox.dataset.toko;
        const harga = Number(checkoutBox.dataset.harga || 0);

        const formatRupiah = (angka) =>
            'Rp' + Number(angka).toLocaleString('id-ID');

        const updateCheckout = () => {
            const rawQty = parseInt(jumlahInput ? jumlahInput.value : '1', 10);
            const maxQty = jumlahInput ? parseInt(jumlahInput.max || '999', 10) : 999;
            const qty = Math.min(Math.max(Number.isNaN(rawQty) ? 1 : rawQty, 1), maxQty);

            if (jumlahInput) {
                jumlahInput.value = String(qty);
            }

            const total = harga * qty;
            if (estimasiTotal) {
                estimasiTotal.textContent = formatRupiah(total);
            }

            const selectedMetode = checkoutBox.querySelector('input[name="metode_pembayaran"]:checked');
            const namaMetode = selectedMetode ? selectedMetode.value : 'Konfirmasi via WhatsApp';

            if (teksInstruksi && selectedMetode && selectedMetode.dataset.instruksi) {
                teksInstruksi.textContent = selectedMetode.dataset.instruksi;
            }

            const pesan = [
                `Halo ${toko}, saya mau pesan:`,
                `- Produk: ${nama}`,
                `- Jumlah: ${qty}`,
                `- Estimasi Total: ${formatRupiah(total)}`,
                `- Metode Pembayaran: ${namaMetode}`,
            ].join('\n');

            btnPesanWa.href = `https://wa.me/${wa}?text=${encodeURIComponent(pesan)}`;
        };

        if (jumlahInput) {
            jumlahInput.addEventListener('input', updateCheckout);
            jumlahInput.addEventListener('change', updateCheckout);
        }

        checkoutBox.querySelectorAll('input[name="metode_pembayaran"]').forEach((radio) => {
            radio.addEventListener('change', updateCheckout);
        });

        updateCheckout();
    }

    // 2. Toggle tampilkan/sembunyikan password di halaman login
    document.querySelectorAll('.toggle-pass').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.target);
            if (!target) return;
            const show = target.type === 'password';
            target.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Tutup' : 'Lihat';
        });
    });

    // 3. Konfirmasi untuk aksi hapus / reset data
    document.querySelectorAll('form.confirm-form').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const message = form.dataset.confirm || 'Yakin ingin melanjutkan tindakan ini?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });
});
