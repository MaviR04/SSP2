<x-layout>
    <div class="mt-4 text-lg">
        <strong>Sorted Products</strong>
        <ul>
            @foreach ($products as $product )
                <li class="mb-2">
                    <strong>{{ $product->name }}</strong> - {{ $product->description }} - ${{ $product->price }}
                </li>
            @endforeach
        </ul>
    </div>
</x-layout>