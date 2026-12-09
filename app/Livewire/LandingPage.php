<?php

namespace App\Livewire;

use App\Actions\StoreContactMessage;
use App\Models\Certificates as CertificatesModel;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Skill;
use App\Support\VariablePerPagePaginator;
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

    public string $selectedSector = 'all';

    public function setSector(string $sector): void
    {
        if (! in_array($sector, ['all', 'web_mobile', 'ai', 'other'], true)) {
            $sector = 'all';
        }

        $this->selectedSector = $sector;
        $this->resetPage('projectsPage');
    }

    public function render()
    {
        $projectsQuery = Project::query()->orderByDesc('is_pinned')->latest()->latest('id');

        match ($this->selectedSector) {
            'web_mobile' => $projectsQuery->whereIn('sector', ['Website', 'Mobile App']),
            'ai' => $projectsQuery->where('sector', 'AI Applications'),
            'other' => $projectsQuery->whereNotIn('sector', ['Website', 'Mobile App', 'AI Applications']),
            default => null,
        };

        $firstPagePerPage = $this->selectedSector === 'all' ? 5 : 6;
        $projects = VariablePerPagePaginator::paginateQuery(
            query: $projectsQuery,
            firstPagePerPage: $firstPagePerPage,
            subsequentPerPage: 6,
            pageName: 'projectsPage',
        );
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

        return view('livewire.main.index', compact(
            'projects',
            'totalProjects',
            'websiteMobileProjects',
            'aiProjects',
            'otherProjects',
            'certificates',
            'experiences',
            'skills',
            'resume'
        ))->layout('layouts.main');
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

    public function refreshProjects(): void
    {
        //
    }
}
