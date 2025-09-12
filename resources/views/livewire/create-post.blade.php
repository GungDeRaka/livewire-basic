<div class="max-w-md mx-auto">

    <h2 class="font-bold text-2xl">Create Post</h2>

    <form wire:submit="save" class="flex flex-col space-y-2">
        {{-- title --}}
        <label for="" class="p-2">
            <span class="font-meidum">Title</span>
            <input wire:model="title" type="text" class="border w-full border-gray-300 rounded-md p-1">
            @error('title')
                <em class="text-red-600">{{ $message }}</em>
            @enderror
        </label>

        {{-- content --}}
        <label for="" class="p-2">
            <span class="font-medium">Content</span>
            <textarea wire:model="content" class="border border-gray-300 w-full rounded-md p-1"></textarea>
            <small>
                Words:
                <span class="text-green-600" x-text="$wire.content.split(' ').length - 1"></span>
            </small>
            @error('content')
                <em>{{ $message }}</em>
            @enderror
        </label>

        {{-- submit --}}
        <button type="submit" class="rounded-sm border border-gray-700 m-2">Save</button>
    </form>

    {{--! belajar menggunakan alpinejs: alpine js membantu kita membuat beberapa komputasi tanpa menyentuh database, contohnya membuat counter dibawah  --}}
    <h2 class="font-bold text-xl">Belajar alpine</h2>
    <div x-data="{count:0}" class="flex space-x-2 items-center m-4 border border-black p-3">
        <span x-text="count"></span>
        <button x-on:click="count++" class="rounded-md border border-amber-600">+</button>
    </div>

    {{--? kemudian kamu bisa mengkoneksikan livewire dengan alpine menggunakan $wire.[nama variable]  --}}
    {{-- bisa juga kamu tampahkan fungsi pada js sperti: .toUppercase ; length ; etc --}}

    Curretnt title:<h2 class="font-bold text-xl text-green-500" x-text="$wire.title.length"></h2>
</div>
