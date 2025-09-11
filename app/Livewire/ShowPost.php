<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Post;

#[Title('Posts Page')]
class ShowPost extends Component
{

    public function delete(Post $post){
        $post->delete();
    }
    public function render()
    {
        return view('livewire.show-post', ['posts' => Post::all()]);
    }
}
