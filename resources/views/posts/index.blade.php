<x-layout>
    <h1 class="text-2xl font-bold mb-4">
        All Posts
    </h1>
    @foreach ($posts as $post)
        <h2 class="text-xl font-semibold">
            {{ $post->title }}
        </h2>
        <p class="text-gray-700">
                {{ $post->content }}
            </p>
        <p class="text-sm text-gray-700">
            By {{ $post->user->name }}
        </p>
    @endforeach
    <livewire:product-image-upload productId="4" />
</x-layout>