@csrf

<x-input label="Nama kategori" name="name" :value="old('name', $category?->name)" autofocus />

<div class="flex gap-2">
    <x-button>Simpan</x-button>
    <a href="{{ route('admin.categories.index') }}"
       class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
</div>
