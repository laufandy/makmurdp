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

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block font-semibold mb-2">Panjang (cm)</label>
        <input
            type="number"
            name="panjang"
            id="panjang"
            step="0.01"
            min="0.01"
            required
            class="w-full border rounded-xl px-4 py-3">
    </div>
    <div>
        <label class="block font-semibold mb-2">Lebar (cm)</label>
        <input
            type="number"
            name="lebar"
            id="lebar"
            step="0.01"
            min="0.01"
            required
            class="w-full border rounded-xl px-4 py-3">
    </div>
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
