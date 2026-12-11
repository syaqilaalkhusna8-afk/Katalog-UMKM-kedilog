@props(['product'])

<a href="{{ route('catalog.show', $product) }}"
   class="block overflow-hidden rounded-xl bg-white ring-1 ring-gray-200 transition hover:shadow-md">
    <div class="flex h-36 items-center justify-center bg-gray-100 text-xs text-gray-400">
        @if ($product->photo)
            <img src="{{ asset('storage/'.$product->photo) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
        @else
            Tanpa foto
        @endif
    </div>
    <div class="space-y-1 p-4">
        <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
        <p class="font-medium">{{ $product->name }}</p>
        <p class="text-sm text-indigo-700">{{ $product->rupiah() }}</p>
        @unless ($product->isAvailable())
            <p class="text-xs font-medium text-red-600">Stok habis</p>
        @endunless
    </div>
</a>
