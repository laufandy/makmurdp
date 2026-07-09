<div class="mb-4">
    <label class="block font-semibold mb-2">Bahan</label>
    <select
        name="bahan_id"
        id="bahanId"
        required
        class="w-full border rounded-xl px-4 py-3">
        <option value="">— Pilih Bahan —</option>
        @foreach($bahans as $bahan)
            <option value="{{ $bahan->id }}">{{ $bahan->nama_bahan }}</option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label class="block font-semibold mb-2">Sisi</label>
    <select
        name="sisi"
        id="sisi"
        required
        class="w-full border rounded-xl px-4 py-3">
        <option value="1 Sisi">1 Sisi</option>
        <option value="2 Sisi">2 Sisi</option>
    </select>
</div>

<div class="mb-4">
    <label class="block font-semibold mb-2">Jumlah (Qty)</label>
    <input
        type="number"
        name="qty"
        id="qty"
        value="1"
        min="1"
        required
        class="w-full border rounded-xl px-4 py-3">
</div>

<div id="sectionFinishing" class="mb-4 hidden">
    <label class="block font-semibold mb-2">Finishing</label>
    <div class="space-y-2">
        @foreach($finishings as $finishing)
            <label class="flex items-center gap-2">
                <input
                    type="checkbox"
                    name="finishing_ids[]"
                    value="{{ $finishing->id }}"
                    class="finishing-checkbox rounded">
                {{ $finishing->nama_finishing }}
            </label>
        @endforeach
    </div>
</div>
