<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('My Todo List')]
// diatas merupakan cara memberi titel pada halaman livewire dengan menggunakan attribute title
class Todos extends Component
{
    public $todo = '';

    public $todos = [
        'Learn Laravel',
        'Learn Livewire',
        'Learn AlpineJS',
        'Learn ReactJS',
        'Learn VueJS',
    ];
    public function updated($property, $value) {
        $this->todo = strtoupper($value);
    }
    // function update memiliki 2 parameter, yaitu property yang di update dan value nya
    // function ini akan dijalankan setiap ada perubahan pada property yang di bind ke inputan
    // misal pada inputan di bind pada property todo, maka function ini akan dijalankan setiap ada perubahan pada inputan

    public function add()
    {
        $this->todos[] = $this->todo;
        //* $this->todo=''; bisa pake ini untuk clear input
        //? bisa juga pake reset 
        $this->reset('todo');
    }

    //kalau pake mount, maka function ini akan dijalankan pertama kali ketika component di load
    // seperti menggunakan initstate pada flutter
    public function mount() {

    }

    public function render()
    {
        return view('livewire.todos');
    }
}
