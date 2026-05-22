<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;

class LandingPage extends Component
{
    public function render()
    {
        $projects = Project::latest()->take(6)->get();
        $totalProjects = Project::count();
        $websiteMobileProjects = Project::whereIn('sector', ['website', 'mobile'])->count();
        $aiProjects = Project::where('sector', 'Artificial Intelligence')->count();
        $otherProjects = Project::whereNotIn('sector', ['website', 'mobile', 'Artificial Intelligence'])->count();

        return view('livewire.main.index', compact('projects', 'totalProjects', 'websiteMobileProjects', 'aiProjects', 'otherProjects'))->layout('layouts.main');
        
    }

    public function refreshProjects()
    {
         //
    }
}

