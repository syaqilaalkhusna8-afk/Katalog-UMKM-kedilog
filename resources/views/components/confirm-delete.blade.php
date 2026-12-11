{{-- Dialog konfirmasi hapus (A06, A09, A12, A17). Isi slot = rincian data yang akan dihapus. --}}
@props([
    'action',
    'title' => 'Hapus data ini?',
    'message' => null,
    'label' => 'Hapus',
    'variant' => 'secondary',
    'confirm' => 'Ya, hapus',
    'blocked' => null,
    'warning' => null,
])

<div class="inline-block">
    <x-button type="button" :variant="$variant" onclick="this.parentElement.querySelector('dialog').showModal()">{{ $label }}</x-button>

    <dialog class="m-auto w-[calc(100%-2rem)] max-w-[720px] rounded-2xl border border-line bg-white p-8 shadow-panel backdrop:bg-ink/40">
        <h2 class="text-[26px] font-semibold leading-9 text-ink">{{ $title }}</h2>

        @if ($slot->isNotEmpty())
            <div class="mt-5 space-y-1.5">{{ $slot }}</div>
        @endif

        @if ($message)
            <p class="mt-5 text-sm leading-[21px] text-muted">{{ $message }}</p>
        @endif

        @if ($warning && ! $blocked)
            <x-alert type="danger" title="Perhatian" class="mt-5">{{ $warning }}</x-alert>
        @endif

        @if ($blocked)
            <x-alert type="danger" title="Tidak dapat dihapus" class="mt-5">{{ $blocked }}</x-alert>
        @endif

        <div class="mt-7 flex flex-wrap gap-3">
            @unless ($blocked)
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <x-button variant="danger">{{ $confirm }}</x-button>
                </form>
            @endunless

            <x-button type="button" variant="secondary" onclick="this.closest('dialog').close()">{{ $blocked ? 'Kembali' : 'Batal' }}</x-button>
        </div>
    </dialog>
</div>
