<?php

namespace App\Livewire;

use App\Actions\StoreContactMessage;
use App\Models\Certificates as CertificatesModel;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithPagination;

class LandingPage extends Component
{
    use WithPagination;

    public string $name = '';

    public string $contact = '';

    public string $subject = '';

    public string $message = '';

    public string $contactSuccess = '';

    public string $resumeRequestName = '';

    public string $resumeRequestContact = '';

    public string $resumeRequestPurpose = '';

    public string $resumeRequestType = '';

    public string $resumeRequestSuccess = '';

    public bool $resumeRequestOpen = false;

    public function render()
    {
        $projects = Project::orderByDesc('is_pinned')->latest()->paginate(9, ['*'], 'projectsPage');
        $totalProjects = Project::count();
        $websiteMobileProjects = Project::whereIn('sector', ['Website', 'Mobile App'])->count();
        $aiProjects = Project::where('sector', 'AI Applications')->count();
        $otherProjects = Project::whereNotIn('sector', ['Website', 'Mobile App', 'AI Applications'])->count();
        $experiences = Experience::query()->orderByDesc('start_date')->latest('id')->get();
        $skills = Skill::query()->orderBy('category')->orderBy('name')->get();

        $certificates = CertificatesModel::orderByDesc('is_pinned')
            ->latest()
            ->paginate(12, ['*'], 'certificatesPage');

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

    public function prepareResumeRequest(string $type): void
    {
        $this->resumeRequestType = $type;
        $this->resumeRequestSuccess = '';
        $this->resumeRequestOpen = true;
    }

    public function closeResumeRequest(): void
    {
        $this->resumeRequestOpen = false;
    }

    public function submitResumeRequest(StoreContactMessage $storeContactMessage): void
    {
        $validated = $this->validate([
            'resumeRequestName' => ['required', 'string', 'max:255'],
            'resumeRequestContact' => ['required', 'string', 'max:255', 'regex:/^([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}|\+?\d[\d\s().-]{7,}\d)$/'],
            'resumeRequestPurpose' => ['required', 'string', 'min:5', 'max:2000'],
            'resumeRequestType' => ['required', 'in:id,en'],
        ]);

        $storeContactMessage->handle([
            'name' => $validated['resumeRequestName'],
            'contact' => $validated['resumeRequestContact'],
            'subject' => sprintf('Resume Request (%s)', strtoupper($validated['resumeRequestType'])),
            'message' => sprintf("Resume request.\nPurpose: %s", $validated['resumeRequestPurpose']),
        ], request()->ip(), request()->userAgent());

        $this->reset(['resumeRequestName', 'resumeRequestContact', 'resumeRequestPurpose']);
        $this->resumeRequestSuccess = 'Request sent. I will respond soon with the resume.';
        $this->resumeRequestOpen = false;

        $this->dispatch('portfolio-swal',
            title: 'Request Sent',
            text: 'Your resume request has been saved. A response will follow soon.',
            icon: 'success'
        );
    }

    public function refreshProjects()
    {
        //
    }
}
