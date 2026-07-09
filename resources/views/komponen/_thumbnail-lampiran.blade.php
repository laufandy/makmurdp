@php
    $sizeClass = $sizeClass ?? 'w-20 h-20';
    $showFilename = $showFilename ?? false;
    $mime = $lampiran->mime ?? '';
    $isImage = str_starts_with($mime, 'image/');
    $isPdf = $mime === 'application/pdf' || str_ends_with(strtolower($lampiran->nama_asli ?? ''), '.pdf');
@endphp

<a
    href="{{ asset('storage/' . $lampiran->path) }}"
    target="_blank"
    class="block group"
    title="{{ $lampiran->nama_asli }}">
    @if($isImage)
        <img
            src="{{ asset('storage/' . $lampiran->path) }}"
            alt="{{ $lampiran->nama_asli }}"
            class="{{ $sizeClass }} object-cover rounded-lg border hover:border-brand transition group-hover:border-brand">
    @else
        <div class="{{ $sizeClass }} flex flex-col items-center justify-center rounded-lg border border-gray-200 bg-gray-50 hover:border-brand transition group-hover:border-brand p-2 text-center">
            <span class="text-2xl leading-none">{{ $isPdf ? '📄' : '📎' }}</span>
            <span class="text-[10px] text-gray-600 mt-1 uppercase font-medium">{{ $isPdf ? 'PDF' : 'File' }}</span>
        </div>
    @endif
    @if($showFilename)
        <p class="text-xs text-gray-600 mt-1 max-w-32 truncate">{{ $lampiran->nama_asli }}</p>
    @endif
</a>
