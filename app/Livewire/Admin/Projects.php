<?php

namespace App\Livewire\Admin;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Projects extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $showModal = false;

    public string $modalMode = 'create';

    public ?int $editingProjectId = null;

    public ?string $assetPreview = null;

    public $title = '';

    public $sector = '';

    public $brief = '';

    public $deployment_date = '';

    public $status = '';

    public $tech_stack = [];

    public $documentation = '';

    public bool $is_pinned = false;

    public $asset;

    public $availableStacks = [
        'Laravel',
        'CodeIgniter',
        'React Native',
        'Vue.js',
        'Angular',
        'Vite',
        'React',
        'Python',
        'PHP',
        'JavaScript',
        'Django',
        'Node.js',
        'Swift',
        'SwiftUI',
        'Flutter',
        'React',
        'Livewire',
        'Tailwind',
        'Bootstrap',
        'MySQL',
        'SQLServer',
        'AlpineJS',
    ];

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'sector' => 'required|string|max:255',
            'brief' => 'nullable|string',

            'tech_stack' => 'nullable|array',
            'deployment_date' => 'nullable|date',
            'status' => 'nullable|string|max:255',
            'documentation' => 'nullable|string',
            'is_pinned' => 'boolean',

            'asset' => 'nullable|image|max:2048',
        ];
    }

    public function save()
    {
        if ($this->modalMode === 'view') {
            return;
        }

        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }
        $this->validate();

        try {
            $path = null;

            if ($this->asset) {
                $path = $this->asset->store('projects', 'public');
            }

            if ($this->modalMode === 'edit' && $this->editingProjectId) {
                $project = Project::find($this->editingProjectId);

                if (! $project) {
                    $this->dispatch(
                        'portfolio-swal',
                        title: 'Project Missing',
                        text: 'The selected project was not found.',
                        icon: 'error'
                    );

                    return;
                }

                if ($path && $project->asset && Storage::disk('public')->exists($project->asset)) {
                    Storage::disk('public')->delete($project->asset);
                }

                $project->update([
                    'title' => $this->title,
                    'sector' => $this->sector,
                    'brief' => $this->brief,
                    'tech_stack' => $this->tech_stack,
                    'deployment_date' => $this->deployment_date,
                    'status' => $this->status,
                    'asset' => $path ?? $project->asset,
                    'documentation' => $this->documentation,
                    'is_pinned' => $this->is_pinned,
                ]);

                $this->dispatch('project-updated');
            } else {
                Project::create([
                    'title' => $this->title,
                    'sector' => $this->sector,
                    'brief' => $this->brief,
                    'tech_stack' => $this->tech_stack,
                    'deployment_date' => $this->deployment_date,
                    'status' => $this->status,
                    'asset' => $path,
                    'documentation' => $this->documentation,
                    'is_pinned' => $this->is_pinned,
                ]);

                $this->dispatch('project-created');
            }

            $this->dispatch(
                'portfolio-swal',
                title: $this->modalMode === 'edit' ? 'Project Updated' : 'Project Saved',
                text: $this->modalMode === 'edit'
                    ? 'Project changes have been saved.'
                    : 'Project has been added to the portfolio.',
                icon: 'success'
            );

            // capture mode before reset so flash message is accurate
            $mode = $this->modalMode;

            $this->resetForm();

            $this->showModal = false;

            session()->flash('success', $mode === 'edit' ? 'Project updated successfully.' : 'Project created successfully.');
        } catch (\Throwable $e) {
            $this->dispatch(
                'portfolio-swal',
                title: 'Project Failed',
                text: $e->getMessage(),
                icon: 'error'
            );
        }
    }

    public function deleteProject(int $projectId): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }
        $project = Project::find($projectId);

        if (! $project) {
            $this->dispatch(
                'portfolio-swal',
                title: 'Project Missing',
                text: 'The selected project was not found.',
                icon: 'error'
            );

            return;
        }

        if ($project->asset && Storage::disk('public')->exists($project->asset)) {
            Storage::disk('public')->delete($project->asset);
        }

        $project->delete();

        $this->dispatch(
            'portfolio-swal',
            title: 'Project Deleted',
            text: 'Project removed from the portfolio.',
            icon: 'success'
        );
    }

    public function resetForm()
    {
        $this->modalMode = 'create';
        $this->editingProjectId = null;
        $this->assetPreview = null;
        $this->title = '';
        $this->sector = '';
        $this->brief = '';
        $this->deployment_date = '';
        $this->tech_stack = [];
        $this->status = '';
        $this->asset = null;
        $this->documentation = '';
        $this->is_pinned = false;
    }

    public function openModal()
    {
        $this->resetForm();
        $this->modalMode = 'create';
        $this->showModal = true;
    }

    protected function fillFormFromProject(Project $project): void
    {
        $this->title = $project->title ?? '';
        $this->sector = $project->sector ?? '';
        $this->brief = $project->brief ?? '';
        $this->deployment_date = $project->deployment_date ? (string) $project->deployment_date : '';
        $this->status = $project->status ?? '';
        $this->tech_stack = $project->tech_stack ?? [];
        $this->documentation = $project->documentation ?? '';
        $this->is_pinned = (bool) $project->is_pinned;
        $this->assetPreview = $project->asset;
        $this->asset = null;
        $this->editingProjectId = $project->id;
    }

    public function viewProject(int $projectId): void
    {
        $project = Project::find($projectId);

        if (! $project) {
            $this->dispatch(
                'portfolio-swal',
                title: 'Project Missing',
                text: 'The selected project was not found.',
                icon: 'error'
            );

            return;
        }

        $this->resetForm();
        $this->fillFormFromProject($project);
        $this->modalMode = 'view';
        $this->showModal = true;
    }

    public function editProject(int $projectId): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }

        $project = Project::find($projectId);

        if (! $project) {
            $this->dispatch(
                'portfolio-swal',
                title: 'Project Missing',
                text: 'The selected project was not found.',
                icon: 'error'
            );

            return;
        }

        $this->resetForm();
        $this->fillFormFromProject($project);
        $this->modalMode = 'edit';
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->resetForm();
        $this->showModal = false;
    }

    public function render()
    {
        $statusCounts = Project::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('livewire.admin.projects', [
            'projects' => Project::orderByDesc('is_pinned')->latest()->paginate(9),

            'activeCount' => $statusCounts['active'] ?? 0,

            'pendingCount' => $statusCounts['pending'] ?? 0,

            'doneCount' => $statusCounts['done'] ?? 0,
        ]);
    }

    public function togglePin(int $projectId): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }

        $project = Project::find($projectId);

        if (! $project) {
            $this->dispatch(
                'portfolio-swal',
                title: 'Project Missing',
                text: 'The selected project was not found.',
                icon: 'error'
            );

            return;
        }

        $project->is_pinned = ! $project->is_pinned;
        $project->save();

        $this->dispatch(
            'portfolio-swal',
            title: $project->is_pinned ? 'Project Pinned' : 'Project Unpinned',
            text: $project->is_pinned
                ? 'Project is now highlighted at the top.'
                : 'Project removed from the highlighted list.',
            icon: 'success'
        );
    }
}
