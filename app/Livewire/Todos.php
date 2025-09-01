<?php

namespace App\Livewire;

use Livewire\Component;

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

    public function add()
    {
        $this->todos[] = $this->todo;
        //* $this->todo=''; bisa pake ini untuk clear input
        //? bisa juga pake reset
        $this->reset('todo');
    }
    public function render()
    {
        return view('livewire.todos');
    }
}
