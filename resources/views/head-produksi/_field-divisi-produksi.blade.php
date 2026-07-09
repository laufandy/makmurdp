<label class="block mb-2 font-semibold">
    Divisi Produksi
</label>
<p class="text-sm text-gray-500 mb-2">
    Penanggung jawab pengerjaan paket ini di lantai produksi. Kosongkan jika paket murni tanpa divisi khusus.
</p>
<select
    name="departemen_produksi"
    class="w-full border rounded-lg p-3">
    <option value="">— Belum ditentukan —</option>
    @foreach(config('produksi.jenis_ke_divisi') as $kode => $namaDivisi)
        <option value="{{ $kode }}">{{ $namaDivisi }}</option>
    @endforeach
</select>
