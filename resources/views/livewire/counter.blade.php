<div>
    {{-- The best athlete wants his opponent at his best. --}}
    <h1>Count: {{ $count }}</h1>
    <button wire:click='increment(4)'>+</button>
    {{-- <button wire:mouseenter='increment'>+</button> 
    ! coba coba lagi fungsi button livewire lainnya yaa
    --}}
    <button wire:click='decrement'>-</button>
    <button wire:click='resets'>Reset</button>
</div>
