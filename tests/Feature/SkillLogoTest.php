<?php

namespace Tests\Feature;

use App\Livewire\Admin\Skills as AdminSkills;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SkillLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_skill_monogram_generates_compact_initials()
    {
        $this->assertSame('TC', Skill::monogramFor('TAILWIND CSS'));
        $this->assertSame('RJ', Skill::monogramFor('REACT.JS'));
        $this->assertSame('LA', Skill::monogramFor('LARAVEL'));
        $this->assertSame('C', Skill::monogramFor('C'));
        $this->assertSame('SK', Skill::monogramFor('   '));
    }

    public function test_landing_page_renders_uploaded_skill_logo_and_monogram_fallback()
    {
        Skill::create([
            'name' => 'LARAVEL',
            'category' => 'Core / Backend Development',
            'logo' => 'skills/laravel.png',
        ]);

        Skill::create([
            'name' => 'TAILWIND CSS',
            'category' => 'Frontend & UI Experience',
            'logo' => null,
        ]);

        Skill::create([
            'name' => 'DOCKER',
            'category' => 'Tools & Infrastructure',
            'logo' => null,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('skills-grid-surface', false)
            ->assertSee('skills-marquee-viewport', false)
            ->assertSee('skills-marquee-row', false)
            ->assertSee('data-marquee-direction="left"', false)
            ->assertSee('data-marquee-direction="right"', false)
            ->assertSee('bg-[#EEF2FF]/95', false)
            ->assertSee('bg-[#E0F2FE]/95', false)
            ->assertSee('bg-[#FEFCE8]/95', false)
            ->assertSee('storage/skills/laravel.png', false)
            ->assertSee('alt="LARAVEL logo"', false)
            ->assertSee('LARAVEL')
            ->assertSee('TAILWIND CSS')
            ->assertSee('DOCKER')
            ->assertSee('TC')
            ->assertSee('DO');
    }

    public function test_authenticated_admin_can_upload_replace_remove_and_delete_skill_logos()
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user);

        $firstLogo = UploadedFile::fake()->image('laravel.png', 120, 120);

        $component = Livewire::test(AdminSkills::class)
            ->set('name', 'Laravel')
            ->set('category', 'Core / Backend Development')
            ->set('logo', $firstLogo)
            ->call('save')
            ->assertHasNoErrors();

        $skill = Skill::where('name', 'LARAVEL')->firstOrFail();
        $this->assertNotNull($skill->logo);
        Storage::disk('public')->assertExists($skill->logo);
        $oldLogoPath = $skill->logo;

        // Replace logo with a new upload (supports SVG too)
        $replacementLogo = UploadedFile::fake()->create('laravel-new.svg', 12, 'image/svg+xml');

        $component->call('editSkill', $skill->id)
            ->set('name', 'Laravel 13')
            ->set('logo', $replacementLogo)
            ->call('save')
            ->assertHasNoErrors();

        $skill->refresh();
        $this->assertSame('LARAVEL 13', $skill->name);
        $this->assertNotNull($skill->logo);
        $this->assertNotSame($oldLogoPath, $skill->logo);
        Storage::disk('public')->assertMissing($oldLogoPath);
        Storage::disk('public')->assertExists($skill->logo);
        $secondLogoPath = $skill->logo;

        // Remove logo while editing
        $component->call('editSkill', $skill->id)
            ->call('removeCurrentLogo')
            ->call('save')
            ->assertHasNoErrors();

        $skill->refresh();
        $this->assertNull($skill->logo);
        Storage::disk('public')->assertMissing($secondLogoPath);

        // Upload again and delete the skill cleanly
        $thirdLogo = UploadedFile::fake()->image('laravel-final.webp', 120, 120);

        $component->call('editSkill', $skill->id)
            ->set('logo', $thirdLogo)
            ->call('save')
            ->assertHasNoErrors();

        $skill->refresh();
        $thirdLogoPath = $skill->logo;
        Storage::disk('public')->assertExists($thirdLogoPath);

        $component->call('deleteSkill', $skill->id);

        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
        Storage::disk('public')->assertMissing($thirdLogoPath);
    }

    public function test_guest_cannot_create_or_delete_skills()
    {
        Storage::fake('public');

        $existing = Skill::create([
            'name' => 'DOCKER',
            'category' => 'Tools & Infrastructure',
        ]);

        Livewire::test(AdminSkills::class)
            ->set('name', 'Kubernetes')
            ->set('category', 'Tools & Infrastructure')
            ->call('save')
            ->assertDispatched('portfolio-swal');

        $this->assertDatabaseMissing('skills', ['name' => 'KUBERNETES']);

        Livewire::test(AdminSkills::class)
            ->call('deleteSkill', $existing->id)
            ->assertDispatched('portfolio-swal');

        $this->assertDatabaseHas('skills', ['id' => $existing->id]);
    }
}
