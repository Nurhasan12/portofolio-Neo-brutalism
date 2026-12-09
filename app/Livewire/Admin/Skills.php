<?php

namespace App\Livewire\Admin;

use App\Models\Skill;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Skills extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $category = 'Core / Backend Development';

    public ?int $editingSkillId = null;

    public $logo = null;

    public ?string $existingLogo = null;

    public bool $removeLogo = false;

    public array $categories = [
        'Core / Backend Development' => 'Core / Backend Development',
        'Frontend & UI Experience' => 'Frontend & UI Experience',
        'Tools & Infrastructure' => 'Tools & Infrastructure',
    ];

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Core / Backend Development,Frontend & UI Experience,Tools & Infrastructure'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:1024'],
        ];
    }

    public function editSkill(int $skillId): void
    {
        $skill = Skill::find($skillId);

        if (! $skill) {
            $this->dispatch('portfolio-swal',
                title: 'Error',
                text: 'Skill not found',
                icon: 'error'
            );

            return;
        }

        $this->editingSkillId = $skill->id;
        $this->name = $skill->name;
        $this->category = $skill->category;
        $this->existingLogo = $skill->logo;
        $this->logo = null;
        $this->removeLogo = false;
        $this->resetValidation();
    }

    public function removeCurrentLogo(): void
    {
        $this->logo = null;
        $this->existingLogo = null;
        $this->removeLogo = true;
    }

    public function save(): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }

        $validated = $this->validate();
        $storedPath = $this->logo ? $this->logo->store('skills', 'public') : null;
        $wasEditing = $this->editingSkillId !== null;

        if ($wasEditing) {
            $skill = Skill::find($this->editingSkillId);

            if (! $skill) {
                $this->dispatch('portfolio-swal',
                    title: 'Error',
                    text: 'Skill not found',
                    icon: 'error'
                );

                return;
            }

            $finalLogo = $skill->logo;

            if ($storedPath) {
                if ($skill->logo && Storage::disk('public')->exists($skill->logo)) {
                    Storage::disk('public')->delete($skill->logo);
                }
                $finalLogo = $storedPath;
            } elseif ($this->removeLogo) {
                if ($skill->logo && Storage::disk('public')->exists($skill->logo)) {
                    Storage::disk('public')->delete($skill->logo);
                }
                $finalLogo = null;
            }

            $skill->update([
                'name' => strtoupper(trim($validated['name'])),
                'category' => $validated['category'],
                'logo' => $finalLogo,
            ]);
        } else {
            Skill::create([
                'name' => strtoupper(trim($validated['name'])),
                'category' => $validated['category'],
                'logo' => $storedPath,
            ]);
        }

        $this->resetForm();

        $this->dispatch('portfolio-swal',
            title: $wasEditing ? 'Updated' : 'Success',
            text: $wasEditing ? 'Skill updated successfully' : 'Skill saved successfully',
            icon: 'success'
        );
    }

    public function deleteSkill(int $skillId): void
    {
        if (! auth()->check()) {
            $this->dispatch('portfolio-swal', title: 'Access Denied', text: 'You must be logged in to perform this action.', icon: 'error');

            return;
        }

        $skill = Skill::find($skillId);

        if (! $skill) {
            $this->dispatch('portfolio-swal',
                title: 'Error',
                text: 'Skill not found',
                icon: 'error'
            );

            return;
        }

        if ($skill->logo && Storage::disk('public')->exists($skill->logo)) {
            Storage::disk('public')->delete($skill->logo);
        }

        $skill->delete();

        if ($this->editingSkillId === $skillId) {
            $this->resetForm();
        }

        $this->dispatch('portfolio-swal',
            title: 'Deleted',
            text: 'Skill removed successfully',
            icon: 'success'
        );
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->category = 'Core / Backend Development';
        $this->editingSkillId = null;
        $this->logo = null;
        $this->existingLogo = null;
        $this->removeLogo = false;
        $this->resetValidation();
    }

    public function render()
    {
        $skills = Skill::query()->orderBy('category')->orderBy('name')->get();

        return view('livewire.admin.skills', compact('skills'));
    }
}
