<?php

namespace App\Livewire;

use App\Actions\StoreContactMessage;
use App\Models\Certificates as CertificatesModel;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Skill;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class LandingPage extends Component
{
    public string $name = '';

    public string $contact = '';

    public string $subject = '';

    public string $message = '';

    public string $contactSuccess = '';

    public function render()
    {
        $projects = Project::latest()->take(6)->get();
        $totalProjects = Project::count();
        $websiteMobileProjects = Project::whereIn('sector', ['Website', 'Mobile App'])->count();
        $aiProjects = Project::where('sector', 'AI Applications')->count();
        $otherProjects = Project::whereNotIn('sector', ['Website', 'Mobile App', 'AI Applications'])->count();
        $experiences = Experience::query()->orderByDesc('start_date')->latest('id')->get();
        $skills = Skill::query()->orderBy('category')->orderBy('name')->get();

        $certificates = CertificatesModel::where('is_pinned', true)
            ->latest()
            ->take(15)
            ->get();

        $resume = Resume::first();

        return view('livewire.main.index', compact('projects', 'totalProjects', 'websiteMobileProjects', 'aiProjects', 'otherProjects', 'certificates', 'experiences', 'skills', 'resume'))->layout('layouts.main');
        
    }

    public function submitContact(StoreContactMessage $storeContactMessage): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255', 'regex:/^([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}|\+?\d[\d\s().-]{7,}\d)$/'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $storeContactMessage->handle($validated, request()->ip(), request()->userAgent());

        $this->reset(['name', 'contact', 'subject', 'message']);
        $this->contactSuccess = 'Message sent. I will reply as soon as possible via email or WhatsApp.';

        $this->dispatch('portfolio-swal',
            title: 'Message Sent',
            text: 'Your inquiry has been saved and a response will follow soon.',
            icon: 'success'
        );
    }

    public function refreshProjects()
    {
         //
    }
}

