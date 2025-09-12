<div>
    {{-- Nothing in the world is as soft and yielding as water. --}}
    <h2 class="font-bold text-xl pb-2">Posts</h2>

    <a href="posts/create" class="border border-green-400 bg-green-400 hover:bg-white p-1 rounded-xl">Create Post</a>

    <table class="min-w-full divide-y-2 divide-gray-400 m-4">
        <thead>
            <tr>
                <th class="px-3 py-2 whitespace-nowrap bg-gray-300">No</th>
                <th class="px-3 py-2 whitespace-nowrap bg-gray-300">Title</th>
                <th class="px-3 py-2 whitespace-nowrap bg-gray-300">Content</th>
                <th class="px-3 py-2 whitespace-nowrap bg-gray-300">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-400">
            @foreach ($posts as $post)
            {{--! wire:key digunakan untuk kode unik yg diperlukan oleh php --}}
                <tr wire:key="{{ $post->id }}">
                    <td class="px-3 py-2 whitespace-nowrap">{{ $loop->iteration }}</td>
                    <td class="px-3 py-2 whitespace-nowrap">{{ $post->title }}</td>
                    <td class="px-3 py-2 whitespace-nowrap">{{ str($post->content)->words(9) }}</td>
                    <td class="px-3 py-2 whitespace-nowrap">
                        <button
                            class="inline-block rounded-sm border border-red-600 bg-red-600 px-12 py-3 text-sm font-medium text-white hover:bg-transparent hover:text-red-600 focus:ring-3 focus:outline-hidden"
                            type="button" 
                            {{-- ! wire:click digunakan blade untuk memanggil fungsi dari kontroler  --}}
                            wire:click="delete({{ $post->id }})"
                            
                            {{-- ! wire:confirm untuk mengirim konfirmasi --}} 
                            wire:confirm="Are you sure want to delete this post?">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
