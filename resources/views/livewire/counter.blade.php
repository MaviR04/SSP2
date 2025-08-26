<div class="bg-white p-6 rounded  shadow inline-flex items-center gap-4">
    <button wire:click="increment" class="px-3 py-1 bg-gray-200 rounded">
        +
    </button>
    <span>
        {{ $count }}
    </span>
    <button wire:click="decrement" class="text-xl font-bold">
        -
</button>
</div>
    