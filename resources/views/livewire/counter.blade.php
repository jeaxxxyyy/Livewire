<div class="flex items-center justify-center space-x-4">
    <b class="p-4 bg-gray-400 hover:bg-gray-500" wire:click="increment">+</b>
    <p class="text-teal-400 text-4xl font-bold hover:text-white hover:underline">{{ $count }}</p>
    <b class="p-4 bg-gray-400 hover:bg-gray-500" wire:click="decrement">-</b>
    
    {{-- The Master doesn't talk, he acts. --}}
</div>
