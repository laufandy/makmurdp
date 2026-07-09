<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formCustom');
    if (!form) return;

    const jenis = form.dataset.jenis;
    const bahanSelect = document.getElementById('bahanId');
    const sectionFinishing = document.getElementById('sectionFinishing');
    const totalEl = document.getElementById('totalHarga');
    const csrf = form.querySelector('input[name="_token"]')?.value;

    if (!bahanSelect || !totalEl) return;

    function selectedBahanNama() {
        const opt = bahanSelect.options[bahanSelect.selectedIndex];
        return opt?.dataset?.nama || opt?.text || '';
    }

    function updateCuttingFinishingVisibility() {
        if (jenis !== 'cutting') return;
        const nama = selectedBahanNama();
        const bolehKiss = nama.includes('Size A3+');
        document.querySelectorAll('.finishing-item').forEach(function (el) {
            const isKiss = el.dataset.nama === 'Kiss Cut';
            el.style.display = (isKiss && !bolehKiss) ? 'none' : '';
            if (isKiss && !bolehKiss) {
                el.querySelector('input')?.checked && (el.querySelector('input').checked = false);
            }
        });
    }

    function showFinishingIfReady() {
        const bahanOk = bahanSelect.value !== '';
        let ukuranOk = true;
        if (jenis !== 'a3') {
            const p = parseFloat(document.getElementById('panjang')?.value || 0);
            const l = parseFloat(document.getElementById('lebar')?.value || 0);
            ukuranOk = p > 0 && l > 0;
        } else {
            const qty = parseInt(document.getElementById('qty')?.value || 0, 10);
            ukuranOk = qty > 0;
        }
        if (bahanOk && ukuranOk) {
            sectionFinishing?.classList.remove('hidden');
        } else {
            sectionFinishing?.classList.add('hidden');
        }
    }

    function setTotal(data) {
        if (data?.harga_tersedia && data.harga_format) {
            totalEl.textContent = data.harga_format;
            totalEl.classList.add('text-brand');
            totalEl.classList.remove('text-gray-500');
            return;
        }

        totalEl.textContent = bahanSelect.value ? 'Harga belum diatur' : 'Rp 0';
        totalEl.classList.remove('text-brand');
        totalEl.classList.add('text-gray-500');
    }

    function hitungHarga() {
        if (!bahanSelect.value) {
            totalEl.textContent = 'Rp 0';
            totalEl.classList.add('text-brand');
            totalEl.classList.remove('text-gray-500');
            return;
        }

        totalEl.textContent = 'Menghitung...';
        totalEl.classList.add('text-brand');
        totalEl.classList.remove('text-gray-500');

        const fd = new FormData(form);
        fd.set('jenis', jenis);

        fetch('{{ $hitungHargaUrl ?? '/pesan/hitung-harga' }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
            },
            body: fd,
        })
            .then(function (r) {
                if (!r.ok) throw new Error('Gagal menghitung harga');
                return r.json();
            })
            .then(setTotal)
            .catch(function () {
                totalEl.textContent = 'Gagal menghitung';
                totalEl.classList.remove('text-brand');
                totalEl.classList.add('text-gray-500');
            });
    }

    function onChange() {
        updateCuttingFinishingVisibility();
        showFinishingIfReady();
        hitungHarga();
    }

    form.addEventListener('change', onChange);
    form.addEventListener('input', onChange);
});

</script>
