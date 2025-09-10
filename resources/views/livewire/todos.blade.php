<div>
    <form action="" wire:submit="add">
        <input type="text" wire:model="todo" class="border border-gray-300 rounded-md px-2 py-1">
        {{--!explore model. lebihbanyak lagi
         <input type="text" wire:model.live.debounce="todo">
        ".live" ini berfungsi untuk memantau tiap perubahan huruf saat diketik 
        ".debounce" meneteksi ketika kamu berhenti ngetik 2,5ms akan update --}}
        <button type="submit" class="border" >Add Todo</button>
    </form>

    <span>Current Todo: {{ $todo }}</span>
    <br>
    <hr>
    <br>
    <ul>
        @foreach($todos as $todo)
            <li>{{ $todo }}</li>
        @endforeach
    </ul>
</div>
