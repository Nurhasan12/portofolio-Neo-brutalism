<?php

namespace App\Livewire;

use Livewire\Component;

class LandingPage extends Component
{
    public function render()
    {
        return view('livewire.main.index')->layout('layouts.main');
    }
}
