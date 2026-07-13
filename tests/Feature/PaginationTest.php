<?php

namespace Tests\Feature;

use App\Livewire\Admin\Certificates as AdminCertificates;
use App\Livewire\Admin\Projects as AdminProjects;
use App\Livewire\LandingPage;
use App\Models\Certificates as CertificatesModel;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_paginates_projects_and_certificates()
    {
        // Seed 15 projects
        for ($i = 1; $i <= 15; $i++) {
            Project::create([
                'title' => "Project $i",
                'sector' => 'Website',
                'brief' => "Brief $i",
                'tech_stack' => ['Laravel', 'Vue.js'],
                'deployment_date' => '2026-07-01',
                'status' => 'done',
                'is_pinned' => false,
            ]);
        }

        // Seed 20 certificates
        for ($i = 1; $i <= 20; $i++) {
            CertificatesModel::create([
                'name' => "Certificate $i",
                'holder_name' => "Holder $i",
                'organizer_name' => "Organizer $i",
                'credential_id' => "CRED-$i",
                'issued_at' => '2026-07-01',
                'is_pinned' => false,
            ]);
        }

        Livewire::test(LandingPage::class)
            ->assertViewHas('projects', function ($projects) {
                return $projects->count() === 9 && $projects->total() === 15;
            })
            ->assertViewHas('certificates', function ($certificates) {
                return $certificates->count() === 12 && $certificates->total() === 20;
            });
    }

    public function test_admin_projects_page_paginates_projects()
    {
        // Seed 15 projects
        for ($i = 1; $i <= 15; $i++) {
            Project::create([
                'title' => "Project $i",
                'sector' => 'Website',
                'brief' => "Brief $i",
                'tech_stack' => ['Laravel', 'Vue.js'],
                'deployment_date' => '2026-07-01',
                'status' => 'done',
                'is_pinned' => false,
            ]);
        }

        Livewire::test(AdminProjects::class)
            ->assertViewHas('projects', function ($projects) {
                return $projects->count() === 9 && $projects->total() === 15;
            });
    }

    public function test_admin_certificates_page_paginates_certificates()
    {
        // Seed 20 certificates
        for ($i = 1; $i <= 20; $i++) {
            CertificatesModel::create([
                'name' => "Certificate $i",
                'holder_name' => "Holder $i",
                'organizer_name' => "Organizer $i",
                'credential_id' => "CRED-$i",
                'issued_at' => '2026-07-01',
                'is_pinned' => false,
            ]);
        }

        Livewire::test(AdminCertificates::class)
            ->assertViewHas('certificates', function ($certificates) {
                return $certificates->count() === 12 && $certificates->total() === 20;
            });
    }
}
