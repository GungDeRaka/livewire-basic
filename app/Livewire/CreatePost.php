<?php

namespace App\Livewire;

use App\Models\Post;
use Doctrine\Inflector\Rules\English\Rules;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Create Post')]

class CreatePost extends Component
{

    // ! kita bisa menambahkan parameter message pada validator, selain itu kita juga bisa menambahkan parameter 'as' untuk mengganti nama field pada pesan error
    #[Rule('required', message:'Tambahin Judulnya Bro!')]
    #[Rule('min:4,max:20', message:'Buat judul cuma bisa 4 sampai 20 huruf ya bro!')]
    public $title = '';
    #[Rule('required',message:'Isi kontennya bro!')]
    #[Rule('min:10', message:'Buat konten minimal 10 karakter ya bro!')]
    public $content = '';
    function save() {
        $this->validate();

        /// $this->validate([
        //     'title' => 'required|min:5',
        //     'content' => 'required|min:10'
        // ]);
// we used to use above method to validater, but now we will use rule property right above the var

        Post::create([
            'title' => $this->title,
            'content' => $this->content
        ]);

        $this->redirect('/posts');
    }
    public function render()
    {
        return view('livewire.create-post');
    }
}
