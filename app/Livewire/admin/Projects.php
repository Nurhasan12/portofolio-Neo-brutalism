<?php

namespace App\Livewire\Admin;

use App\Models\Project;
use Livewire\Component;
use Livewire\WithFileUploads;

class Projects extends Component
{
    use WithFileUploads;

    public $showModal = false;

    public $title = '';
    public $sector = '';
    public $brief = '';
    public $deployment_date = '';
    public $status = '';
    public $tech_stack = [];

    public $asset;

    public $availableStacks = [
        'Laravel',
        'CodeIgniter',
        'Python',
        'Django',
        'Node.js',
        'Swift',
        'SwiftUI',
        'Flutter',
        'React',
        'Livewire',
        'Tailwind',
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

            'asset' => 'nullable|image|max:2048',
        ];
    }

    public function save()
    {
        $this->validate();

        $path = null;

        if ($this->asset) {
            $path = $this->asset->store('projects', 'public');
        }

        Project::create([
            'title' => $this->title,
            'sector' => $this->sector,
            'brief' => $this->brief,
            'tech_stack' => $this->tech_stack,
            'deployment_date' => $this->deployment_date,
            'status' => $this->status,
            'asset' => $path,
        ]);

        $this->dispatch('project-created');

        $this->resetForm();

        $this->showModal = false;

        session()->flash('success', 'Project created successfully.');
    }

    public function resetForm()
    {
        $this->title = '';
        $this->sector = '';
        $this->brief = '';
        $this->deployment_date = '';
        $this->tech_stack = [];
        $this->status = '';
        $this->asset = null;
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function render()
    {
    $statusCounts = Project::selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    return view('livewire.admin.projects', [
        'projects' => Project::latest()->get(),

        'activeCount' => $statusCounts['active'] ?? 0,

        'pendingCount' => $statusCounts['pending'] ?? 0,

        'doneCount' => $statusCounts['done'] ?? 0,
    ]);
    }
    
}