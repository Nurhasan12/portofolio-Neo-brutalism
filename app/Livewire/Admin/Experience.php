<?php

namespace App\Livewire\Admin;

use App\Models\Experience as ExperienceModel;
use Livewire\Component;
use Livewire\WithFileUploads;

class Experience extends Component
{
    use WithFileUploads;

    public $showModal = false;

    public $company_name = '';

    public $position = '';

    public $status = '';

    public $start_date = '';

    public $end_date = '';

    public array $description = ['', '', '', '', ''];

    public $technologies = [];

    public $asset;

    protected function rules()
    {
        return [
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'status' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'required|array|size:5',
            'description.*' => 'nullable|string|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'nullable|string',
            'asset' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function save()
    {
        if (! auth()->check()) {
            $this->dispatch('portofolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }
        $this->validate();

        try {
            $path = null;

            if ($this->asset) {
                $path = $this->asset->store('certificates', 'public');
            }

            $description = array_map(
                fn ($item) => is_string($item) ? trim($item) : $item,
                $this->description
            );

            ExperienceModel::create([
                'company_name' => $this->company_name,
                'position' => $this->position,
                'status' => $this->status,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'description' => $description,
                'technologies' => $this->technologies,
                'certificate_path' => $path,
            ]);

            $this->dispatch('experience-created');
            $this->dispatch(
                'portofolio-swal',
                title: 'Success',
                text: 'Experience created successfully',
                icon: 'success'
            );

            $this->resetForm();

            $this->showModal = false;

            session()->flash('success', 'Experience created successfully.');
        } catch (\Throwable $e) {
            $this->dispatch('portofolio-swal',
                title: 'Error',
                text: $e->getMessage(),
                icon: 'error'
            );
        }
    }

    public function render()
    {
        return view('livewire.admin.experience', [
            'experiences' => ExperienceModel::query()->orderByDesc('start_date')->latest('id')->get(),
        ]);
    }

    public function resetForm(): void
    {
        $this->company_name = '';
        $this->position = '';
        $this->status = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->description = ['', '', '', '', ''];
        $this->technologies = [];
        $this->asset = null;
    }
}
