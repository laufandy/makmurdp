@php
    $customItems = $customItems ?? [];
    $paketItems = $paketItems ?? collect();

    $tampil = collect();
    foreach ($paketItems as $item) {
        if ($tampil->count() >= 4) {
            break;
        }
        $tampil->push(['tipe' => 'paket', 'item' => $item]);
    }
    foreach ($customItems as $item) {
        if ($tampil->count() >= 4) {
            break;
        }
        $tampil->push(['tipe' => 'custom', 'item' => $item]);
    }

    $adaItem = $tampil->isNotEmpty();
@endphp

<div class="border-2 border-brand/30 rounded-2xl p-4">

    <h2 class="text-base font-bold mb-3 text-center">
        PRODUK LAINNYA
    </h2>

    @if($adaItem)
        <div style="display:flex; flex-direction:row; gap:8px; width:100%;">

            @foreach($tampil as $entry)
                @if($entry['tipe'] === 'paket')
                    @php $item = $entry['item']; @endphp
                    <a
                        href="/produk/{{ $item->id }}"
                        title="{{ $item->nama_produk }}"
                        style="flex:1; min-width:0; display:block; position:relative; border:1px solid rgba(2,132,199,0.2); border-radius:8px; overflow:hidden; aspect-ratio:1/1; background:url('{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('gambar/default-produk.jpg') }}') center/cover no-repeat #f9fafb;">
                        <div style="position:absolute; left:0; right:0; bottom:0; background:rgba(0,0,0,0.55); padding:4px 2px;">
                            <p style="font-size:9px; font-weight:600; text-align:center; color:#fff; margin:0; line-height:1.2;">
                                {{ $item->nama_produk }}
                            </p>
                        </div>
                    </a>
                @else
                    @php $item = $entry['item']; @endphp
                    <a
                        href="/produk/custom/{{ $item['jenis'] }}"
                        style="flex:1; min-width:0; display:flex; flex-direction:column; align-items:center; justify-content:center; border:1px solid rgba(2,132,199,0.2); border-radius:8px; background:#e0f2fe; aspect-ratio:1/1; padding:4px; text-decoration:none;">
                        <i class="fa-solid {{ $item['ikon'] }}" style="color:#0284c7; font-size:16px; margin-bottom:4px;"></i>
                        <span style="font-size:9px; font-weight:600; text-align:center; color:#1f2937; line-height:1.2;">
                            {{ $item['label'] }}
                        </span>
                    </a>
                @endif
            @endforeach

        </div>
    @else
        <p class="text-center text-gray-500 text-sm">Tidak ada produk lain.</p>
    @endif

</div>
