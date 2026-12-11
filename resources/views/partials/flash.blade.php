@if (session('success'))
    <x-alert title="Berhasil" class="mb-5">{{ session('success') }}</x-alert>
@endif
@if (session('error'))
    <x-alert type="danger" title="Tidak dapat diproses" class="mb-5">{{ session('error') }}</x-alert>
@endif
