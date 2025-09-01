<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 0;

    public function increment($by)
    {
        $this->count=$this->count+ $by;
    }

    public function decrement()
    {
        $this->count--;
    }

    public function resets()
    {
        $this->count = 0;
    }
    public function render()
    {
        return view('livewire.counter');
    }
}
