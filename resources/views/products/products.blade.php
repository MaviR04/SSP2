<x-template>
    <form action="">
        <h2>Insert Products</h2>
        
        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li><x-alert type="fail" message="{{ $error }}" /></li>
                @endforeach
            </ul>
        @endif

        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        <form action="{{ route('') }}" method="post">
            @csrf
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="text" name="description" placeholder="product description" required>
            <input type="number" name="price" placeholder="product price" required>
            <button type="submit">Enter Product</button>
        </form>
    </form>
</x-template>