{{-- Cerita produk lokal. Letakkan foto di public/images/cerita-produk-lokal.jpg (ekspor dari Figma) agar tampil. --}}
@php
    $heroImage = file_exists(public_path('images/cerita-produk-lokal.jpg')) ? asset('images/cerita-produk-lokal.jpg') : null;
@endphp

<div class="relative hidden min-h-[558px] overflow-hidden rounded-2xl bg-tint lg:block"
     @if ($heroImage) style="background-image: url('{{ $heroImage }}'); background-size: cover; background-position: center;" @endif>
    <div class="absolute inset-x-0 bottom-0 h-[218px] bg-dark px-8 pt-7 text-white">
        <p class="text-xs font-semibold uppercase text-gold">Dari lokal, untuk kita</p>
        <p class="mt-3 text-[30px] font-semibold leading-[1.2]">Produk pilihan.<br>Cerita dari tangan lokal.</p>
        <p class="mt-7 text-sm">Temukan karya UMKM dan terhubung langsung dengan penjual.</p>
    </div>
</div>
