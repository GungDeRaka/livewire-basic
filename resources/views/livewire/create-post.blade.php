<div class="max-w-md mx-auto">

    <h2 class="font-bold text-2xl">Create Post</h2>

    <form wire:submit="save" class="flex flex-col space-y-2">
        {{-- title --}}
        <label for="" class="p-2">
            <span class="font-meidum">Title</span>
            <input wire:model="title" type="text" class="border border-gray-300 rounded-md p-1">
            @error('title')
                <em class="text-red-600">{{ $message }}</em>
            @enderror
        </label>

        {{-- content --}}
        <label for="" class="p-2">
            <span class="font-meidum">Content</span>
            <textarea wire:model="content" class="border border-gray-300 rounded-md p-1"></textarea>
            @error('content')
                <em>{{ $message }}</em>
            @enderror
        </label>

        {{-- submit --}}
        <button type="submit" class="rounded-sm border border-gray-700 m-2">Save</button>
    </form>
</div>
