<div>
    <div class="bg-white p-6 rounded shadow max-w-md">
    <h2 class="text-lg font-semibold mb-2">Upload Image for: {{ $product->name }}</h2>

    @if (session('success'))
        <p class="text-green-600 mb-2">{{ session('success') }}</p>
    @endif

    <input type="file" wire:model="photo" class="mb-3">
    @error('photo') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror

    @if ($photo)
        <p class="text-sm text-gray-500 mb-2">Preview:</p>
        <img src="{{ $photo->temporaryUrl() }}" class="rounded mb-3 max-h-48">
    @endif

    <button wire:click="save" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>

    @if ($product->image_path)
        <div class="mt-4">
            <p class="text-sm text-gray-500">Current image:</p>
            <img src="{{ asset('storage/' . $product->image_path) }}" class="rounded max-h-48">
        </div>
    @endif
</div>
</div>
