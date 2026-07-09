@if($histories->count())
<div class="mt-6 bg-white border rounded-2xl p-6">
    <h2 class="font-bold text-lg mb-4">Riwayat Pelacakan</h2>
    <div class="space-y-3">
        @foreach($histories as $history)
            <div class="border-l-4 border-brand pl-4 sm:pl-10 py-1">
                <p class="inline-flex flex-wrap items-center bg-brand text-white rounded-md px-3 py-1 text-sm font-semibold">
                    {{ $history->status_ke }}
                </p>
                <p class="text-sm text-gray-600">
                    {{ $history->created_at?->format('d M Y H:i') }}
                    @if($history->divisi) &middot; {{ $history->divisi }} @endif
                </p>
                @if($history->keterangan)
                    <p class="text-sm text-gray-500 mt-1">{{ $history->keterangan }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif
