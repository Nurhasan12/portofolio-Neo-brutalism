<?php

namespace App\Livewire\Admin;

use App\Models\Skill;
use Livewire\Component;

class Skills extends Component
{
    public string $name = '';

    public string $category = 'Core / Backend Development';

    public array $categories = [
        'Core / Backend Development' => 'Core / Backend Development',
        'Frontend & UI Experience' => 'Frontend & UI Experience',
        'Tools & Infrastructure' => 'Tools & Infrastructure',
    ];

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|in:Core / Backend Development,Frontend & UI Experience,Tools & Infrastructure',
        ];
    }

    public function save(): void
    {
        if (! auth()->check()) {
            $this->dispatch('portofolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }
        $validated = $this->validate();

        Skill::create([
            'name' => strtoupper(trim($validated['name'])),
            'category' => $validated['category'],
        ]);

        $this->resetForm();

        $this->dispatch('portofolio-swal',
            title: 'Success',
            text: 'Skill saved successfully',
            icon: 'success'
        );
    }

    public function deleteSkill(int $skillId): void
    {
        if (! auth()->check()) {
            $this->dispatch('portofolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }
        $skill = Skill::find($skillId);

        if (! $skill) {
            $this->dispatch('portofolio-swal',
                title: 'Error',
                text: 'Skill not found',
                icon: 'error'
            );

            return;
        }

        $skill->delete();

        $this->dispatch('portofolio-swal',
            title: 'Deleted',
            text: 'Skill removed successfully',
            icon: 'success'
        );
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->category = 'Core / Backend Development';
    }

    public function render()
    {
        $skills = Skill::query()->orderBy('category')->orderBy('name')->get();

        return view('livewire.admin.skills', compact('skills'));
    }
}
