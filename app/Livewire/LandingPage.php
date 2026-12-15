<?php

namespace App\Livewire;

use App\Actions\StoreContactMessage;
use App\Models\Certificates as CertificatesModel;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Skill;
use App\Support\VariablePerPagePaginator;
use Livewire\Attributes\Computed;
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

        if ($this->selectedSector === $sector && (int) $this->getPage('projectsPage') === 1) {
            return;
        }

        $this->selectedSector = $sector;
        $this->resetPage('projectsPage');
        unset($this->projects);
    }

    #[Computed]
    public function projectCounts(): array
    {
        $counts = Project::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN sector IN ('Website', 'Mobile App') THEN 1 ELSE 0 END) as web_mobile")
            ->selectRaw("SUM(CASE WHEN sector = 'AI Applications' THEN 1 ELSE 0 END) as ai")
            ->selectRaw("SUM(CASE WHEN sector IS NOT NULL AND sector NOT IN ('Website', 'Mobile App', 'AI Applications') THEN 1 ELSE 0 END) as other")
            ->first();

        return [
            'all' => (int) ($counts->total ?? 0),
            'web_mobile' => (int) ($counts->web_mobile ?? 0),
            'ai' => (int) ($counts->ai ?? 0),
            'other' => (int) ($counts->other ?? 0),
        ];
    }

    #[Computed]
    public function projects(): VariablePerPagePaginator
    {
        $projectsQuery = Project::query()->orderByDesc('is_pinned')->latest()->latest('id');

        match ($this->selectedSector) {
            'web_mobile' => $projectsQuery->whereIn('sector', ['Website', 'Mobile App']),
            'ai' => $projectsQuery->where('sector', 'AI Applications'),
            'other' => $projectsQuery->whereNotIn('sector', ['Website', 'Mobile App', 'AI Applications']),
            default => null,
        };

        $firstPagePerPage = $this->selectedSector === 'all' ? 5 : 6;

        return VariablePerPagePaginator::paginateQuery(
            query: $projectsQuery,
            firstPagePerPage: $firstPagePerPage,
            subsequentPerPage: 6,
            pageName: 'projectsPage',
        );
    }

    #[Computed]
    public function heroProjects()
    {
        return Project::query()
            ->orderByDesc('is_pinned')
            ->latest()
            ->latest('id')
            ->get();
    }

    #[Computed]
    public function certificates()
    {
        return CertificatesModel::orderByDesc('is_pinned')
            ->latest()
            ->paginate(12, ['*'], 'certificatesPage');
    }

    public function render()
    {
        $counts = $this->projectCounts;
        $projects = $this->projects;
        $heroProjects = $this->heroProjects;
        $totalProjects = $counts['all'];
        $websiteMobileProjects = $counts['web_mobile'];
        $aiProjects = $counts['ai'];
        $otherProjects = $counts['other'];
        $certificates = $this->certificates;
        $experiences = Experience::query()->orderByDesc('start_date')->latest('id')->get();
        $skills = Skill::query()->orderBy('category')->orderBy('name')->get();
        $resume = Resume::first();

        return view('livewire.main.index', compact(
            'projects',
            'heroProjects',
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
        unset($this->projects, $this->projectCounts, $this->heroProjects);
    }
}
