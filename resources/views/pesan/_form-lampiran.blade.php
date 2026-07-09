@php
    $izinkanPdf = $izinkanPdf ?? false;
@endphp

<div class="mt-4">
    <label class="block font-semibold mb-2">
        {{ $izinkanPdf ? 'Lampiran (Gambar / PDF)' : 'Lampiran Gambar' }}
    </label>
    <p class="text-sm text-gray-500 mb-2">
        Bisa lebih dari 1 file. Maksimal 10 MB per file
        @if($izinkanPdf)
            (JPG, PNG, GIF, WebP, PDF).
        @else
            (JPG, PNG, GIF, WebP).
        @endif
    </p>
    <input
        type="file"
        name="lampirans[]"
        accept="{{ $izinkanPdf ? 'image/jpeg,image/png,image/gif,image/webp,application/pdf' : 'image/jpeg,image/png,image/gif,image/webp' }}"
        multiple
        class="w-full border rounded-xl px-4 py-3 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand file:text-white file:cursor-pointer">
    @error('lampirans')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
    @error('lampirans.*')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
