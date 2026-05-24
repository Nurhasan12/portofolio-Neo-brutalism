<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;
use App\Models\CertificatesModel;;

class LandingPage extends Component
{
    public function render()
    {
        $projects = Project::latest()->take(6)->get();
        $totalProjects = Project::count();
        $websiteMobileProjects = Project::whereIn('sector', ['website', 'mobile'])->count();
        $aiProjects = Project::where('sector', 'Artificial Intelligence')->count();
        $otherProjects = Project::whereNotIn('sector', ['website', 'mobile', 'Artificial Intelligence'])->count();

        $certificates = CertificatesModel::where('is_pinned', true)
            ->latest()
            ->take(15)
            ->get();

        return view('livewire.main.index', compact('projects', 'totalProjects', 'websiteMobileProjects', 'aiProjects', 'otherProjects', 'certificates'))->layout('layouts.main');
        
    }

    public function refreshProjects()
    {
         //
    }
}

