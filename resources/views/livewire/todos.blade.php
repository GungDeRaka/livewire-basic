<div>
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
    {{--! ini tanpa pake tag form
     <input type="text" wire:model='todo'>
    <button type="button" wire:click='add'>Add new todo</button> 
    ! yg bawah pake tag form--}}

    <form wire:submit='add'>
    <input type="text" wire:model='todo'>
    <button type="submit">Add new todo</button>
    </form>

    <hr>
    <ul>
        @foreach ($todos as $todo)
            <li>{{ $todo }}</li> 
        @endforeach
    </ul>
</div>
