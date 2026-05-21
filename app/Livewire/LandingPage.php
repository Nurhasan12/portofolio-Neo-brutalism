<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;

class LandingPage extends Component
{
    public function render()
    {
        $projects = Project::latest()->take(6)->get();
        return view('livewire.main.index', compact('projects'))->layout('layouts.main');
    }

    public function refreshProjects()
    {
         //
    }
}

