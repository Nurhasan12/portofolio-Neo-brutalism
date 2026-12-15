<?php

namespace Tests\Feature;

use App\Livewire\Admin\Certificates as AdminCertificates;
use App\Livewire\Admin\Projects as AdminProjects;
use App\Livewire\LandingPage;
use App\Models\Certificates as CertificatesModel;
use App\Models\Experience;
use App\Models\Project;
use App\Support\VariablePerPagePaginator;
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
                return $projects->count() === 5
                    && $projects->total() === 15
                    && $projects->lastPage() === 3
                    && $projects->firstItem() === 1
                    && $projects->lastItem() === 5;
            })
            ->assertViewHas('certificates', function ($certificates) {
                return $certificates->count() === 12 && $certificates->total() === 20;
            });
    }

    public function test_landing_page_projects_paginate_five_then_six_across_slides_without_gaps_or_duplicates()
    {
        $createdIds = [];
        for ($i = 1; $i <= 15; $i++) {
            $project = Project::create([
                'title' => "Project $i",
                'sector' => 'Website',
                'brief' => "Brief $i",
                'tech_stack' => ['Laravel', 'Vue.js'],
                'deployment_date' => '2026-07-01',
                'status' => 'done',
                'is_pinned' => false,
            ]);
            $createdIds[] = $project->id;
        }

        $seenIds = [];

        $component = Livewire::test(LandingPage::class)
            ->assertViewHas('projects', function ($projects) use (&$seenIds) {
                $seenIds = array_merge($seenIds, $projects->pluck('id')->all());

                return $projects->count() === 5
                    && $projects->firstItem() === 1
                    && $projects->lastItem() === 5
                    && $projects->hasMorePages() === true;
            })
            ->assertSee('#05');

        $component->call('nextPage', 'projectsPage')
            ->assertViewHas('projects', function ($projects) use (&$seenIds) {
                $seenIds = array_merge($seenIds, $projects->pluck('id')->all());

                return $projects->count() === 6
                    && $projects->firstItem() === 6
                    && $projects->lastItem() === 11
                    && $projects->hasMorePages() === true;
            })
            ->assertSee('#06')
            ->assertSee('#11');

        $component->call('nextPage', 'projectsPage')
            ->assertViewHas('projects', function ($projects) use (&$seenIds) {
                $seenIds = array_merge($seenIds, $projects->pluck('id')->all());

                return $projects->count() === 4
                    && $projects->firstItem() === 12
                    && $projects->lastItem() === 15
                    && $projects->hasMorePages() === false;
            })
            ->assertSee('#12')
            ->assertSee('#15');

        sort($createdIds);
        sort($seenIds);

        $this->assertCount(15, array_unique($seenIds));
        $this->assertSame($createdIds, $seenIds);
    }

    public function test_variable_per_page_paginator_boundary_totals()
    {
        $cases = [
            5 => [5],
            6 => [5, 1],
            11 => [5, 6],
            12 => [5, 6, 1],
        ];

        foreach ($cases as $total => $expectedCounts) {
            Project::query()->delete();

            for ($i = 1; $i <= $total; $i++) {
                Project::create([
                    'title' => "Boundary Project $i",
                    'sector' => 'Website',
                    'brief' => "Brief $i",
                    'tech_stack' => ['Laravel'],
                    'deployment_date' => '2026-07-01',
                    'status' => 'done',
                    'is_pinned' => false,
                ]);
            }

            $expectedLastPage = count($expectedCounts);

            foreach ($expectedCounts as $index => $expectedCount) {
                $page = $index + 1;
                $paginator = VariablePerPagePaginator::paginateQuery(
                    query: Project::query()->orderBy('id'),
                    firstPagePerPage: 5,
                    subsequentPerPage: 6,
                    pageName: 'projectsPage',
                    page: $page,
                );

                $this->assertSame($expectedLastPage, $paginator->lastPage(), "Failed lastPage for total={$total}, page={$page}");
                $this->assertSame($page < $expectedLastPage, $paginator->hasMorePages(), "Failed hasMorePages for total={$total}, page={$page}");
                $this->assertSame($expectedCount, $paginator->count(), "Failed count for total={$total}, page={$page}");
            }
        }
    }

    public function test_landing_page_filtered_sector_paginates_six_per_page_from_page_one()
    {
        for ($i = 1; $i <= 15; $i++) {
            Project::create([
                'title' => "Web Project $i",
                'sector' => 'Website',
                'brief' => "Brief $i",
                'tech_stack' => ['Laravel'],
                'deployment_date' => '2026-07-01',
                'status' => 'done',
                'is_pinned' => false,
            ]);
        }

        $component = Livewire::test(LandingPage::class)
            ->call('setSector', 'web_mobile')
            ->assertViewHas('projects', function ($projects) {
                return $projects->count() === 6
                    && $projects->firstItem() === 1
                    && $projects->lastItem() === 6
                    && $projects->lastPage() === 3;
            });

        $component->call('nextPage', 'projectsPage')
            ->assertViewHas('projects', function ($projects) {
                return $projects->count() === 6
                    && $projects->firstItem() === 7
                    && $projects->lastItem() === 12
                    && $projects->lastPage() === 3;
            });

        $component->call('nextPage', 'projectsPage')
            ->assertViewHas('projects', function ($projects) {
                return $projects->count() === 3
                    && $projects->firstItem() === 13
                    && $projects->lastItem() === 15
                    && $projects->lastPage() === 3;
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

    public function test_landing_page_hides_portrait_photo_and_admin_links_and_filters_by_sector()
    {
        Project::create([
            'title' => 'AI Extractor',
            'sector' => 'AI Applications',
            'brief' => 'Extracts PDF metadata with LLMs.',
            'tech_stack' => ['Laravel', 'Groq AI'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => true,
        ]);

        Project::create([
            'title' => 'Company Website',
            'sector' => 'Website',
            'brief' => 'Modern corporate landing page.',
            'tech_stack' => ['Laravel', 'Tailwind'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        $response = $this->get(route('home'));
        $response->assertOk()
            ->assertSee('Software Engineer')
            ->assertSee('data-gsap-words', false)
            ->assertSee('data-gsap-hero-cta', false)
            ->assertSee('data-motion-card', false)
            ->assertSee('GitHub Contribution Snake')
            ->assertSee('raw.githubusercontent.com/Nurhasan12/Nurhasan12/output/snake.svg', false)
            ->assertDontSee('CITRUS / 06')
            ->assertDontSee('Nurhasan.jpg')
            ->assertDontSee(route('admin.projects'))
            ->assertDontSee(route('admin.experience'))
            ->assertDontSee(route('admin.certificates'));

        Livewire::test(LandingPage::class)
            ->call('setSector', 'ai')
            ->assertViewHas('projects', function ($projects) {
                return $projects->total() === 1 && $projects->first()->title === 'AI Extractor';
            });
    }

    public function test_landing_page_sector_filter_keeps_all_filter_buttons_and_updates_projects()
    {
        Project::create([
            'title' => 'SaaS Web Portal',
            'sector' => 'Website',
            'brief' => 'Scalable web platform.',
            'tech_stack' => ['Laravel', 'TypeScript'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        Project::create([
            'title' => 'RAG Knowledge Assistant',
            'sector' => 'AI Applications',
            'brief' => 'Document retrieval with LLMs.',
            'tech_stack' => ['Python', 'FastAPI'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        Project::create([
            'title' => 'CI/CD Pipeline Tool',
            'sector' => 'Automation',
            'brief' => 'Automated release orchestrator.',
            'tech_stack' => ['Go', 'Docker'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        Livewire::test(LandingPage::class)
            ->call('setSector', 'web_mobile')
            ->assertSee('All')
            ->assertSee('Website & Mobile')
            ->assertSee('AI Apps')
            ->assertSee('Other')
            ->assertSee('<section id="projects" class="scroll-mt-28">', false)
            ->assertViewHas('projects', fn ($projects) => $projects->total() === 1 && $projects->first()->title === 'SaaS Web Portal')
            ->call('setSector', 'ai')
            ->assertSee('All')
            ->assertSee('Website & Mobile')
            ->assertSee('AI Apps')
            ->assertSee('Other')
            ->assertViewHas('projects', fn ($projects) => $projects->total() === 1 && $projects->first()->title === 'RAG Knowledge Assistant')
            ->call('setSector', 'other')
            ->assertSee('All')
            ->assertSee('Website & Mobile')
            ->assertSee('AI Apps')
            ->assertSee('Other')
            ->assertViewHas('projects', fn ($projects) => $projects->total() === 1 && $projects->first()->title === 'CI/CD Pipeline Tool')
            ->call('setSector', 'all')
            ->assertSee('All')
            ->assertSee('Website & Mobile')
            ->assertSee('AI Apps')
            ->assertSee('Other')
            ->assertViewHas('projects', fn ($projects) => $projects->total() === 3);
    }

    public function test_landing_page_experience_section_does_not_enable_scroll_pane_for_three_or_fewer_roles()
    {
        for ($i = 1; $i <= 3; $i++) {
            Experience::create([
                'company_name' => "Company $i",
                'position' => "Engineer Role $i",
                'status' => $i === 1 ? 'Active' : 'Completed',
                'start_date' => sprintf('202%d-01-01', $i),
                'end_date' => $i === 1 ? null : sprintf('202%d-12-01', $i),
                'description' => ["Delivered milestone $i"],
                'technologies' => ['Laravel', 'PostgreSQL'],
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Engineer Role 1')
            ->assertSee('Engineer Role 2')
            ->assertSee('Engineer Role 3')
            ->assertSee('lg:sticky lg:top-28', false)
            ->assertDontSee('data-experience-scroller', false)
            ->assertDontSee('Scroll for more');
    }

    public function test_landing_page_experience_section_enables_three_item_scroll_pane_and_sticky_academic_record_when_more_than_three_roles()
    {
        for ($i = 1; $i <= 5; $i++) {
            Experience::create([
                'company_name' => "Company $i",
                'position' => "Engineer Role $i",
                'status' => $i === 5 ? 'Active' : 'Completed',
                'start_date' => sprintf('202%d-01-01', $i),
                'end_date' => $i === 5 ? null : sprintf('202%d-12-01', $i),
                'description' => ["Delivered milestone $i"],
                'technologies' => ['Laravel', 'Docker'],
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('data-experience-scroller', false)
            ->assertSee('data-visible-count="3"', false)
            ->assertSee('experience-scroll-pane', false)
            ->assertSee('Showing 3 latest · 5 total roles')
            ->assertSee('Scroll for more')
            ->assertSee('lg:sticky lg:top-28', false)
            ->assertSeeInOrder([
                'Engineer Role 5',
                'Engineer Role 4',
                'Engineer Role 3',
                'Engineer Role 2',
                'Engineer Role 1',
            ]);
    }

    public function test_landing_page_projects_render_detail_modals_with_full_untruncated_details()
    {
        $longBrief = "First sentence explaining the architecture and business goal.\nSecond sentence detailing queue workers, caching, and API performance benchmarks that would otherwise be clamped on cards.";

        $heroProject = Project::create([
            'title' => 'Enterprise Telemetry Hub',
            'sector' => 'Website',
            'brief' => $longBrief,
            'tech_stack' => ['Laravel', 'Livewire', 'PostgreSQL', 'Redis', 'Docker', 'Tailwind CSS'],
            'deployment_date' => '2026-08-15',
            'status' => 'in_production',
            'documentation' => 'https://example.com/telemetry-hub',
            'is_pinned' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee("data-project-card-modal=\"project-modal-{$heroProject->id}\"", false)
            ->assertSee("data-open-project-modal=\"project-modal-{$heroProject->id}\"", false)
            ->assertSee('+2')
            ->assertSee("id=\"project-modal-{$heroProject->id}\"", false)
            ->assertSee('closedby="any"', false)
            ->assertSee("aria-labelledby=\"project-modal-title-{$heroProject->id}\"", false)
            ->assertSee($longBrief)
            ->assertSee('Redis')
            ->assertSee('Docker')
            ->assertSee('Tailwind CSS')
            ->assertSee('In Production')
            ->assertSee('Aug 2026')
            ->assertSee('https://example.com/telemetry-hub', false)
            ->assertDontSee('role="dialog"', false)
            ->assertDontSee('aria-modal', false);

        $extraProjects = [];
        for ($i = 1; $i <= 6; $i++) {
            $extraProjects[] = Project::create([
                'title' => "Extra Project $i",
                'sector' => 'Website',
                'brief' => "Full extra brief $i",
                'tech_stack' => ['Laravel', 'Vue.js', 'MySQL', 'Alpine.js'],
                'deployment_date' => '2026-07-01',
                'status' => 'done',
                'is_pinned' => false,
            ]);
        }

        $component = Livewire::test(LandingPage::class)
            ->call('nextPage', 'projectsPage');

        $pageTwoProjects = $component->viewData('projects');
        $this->assertGreaterThan(0, $pageTwoProjects->count());

        foreach ($pageTwoProjects as $pageTwoProject) {
            $component->assertSee("id=\"project-modal-{$pageTwoProject->id}\"", false)
                ->assertSee("data-open-project-modal=\"project-modal-{$pageTwoProject->id}\"", false);
        }
    }

    public function test_landing_page_certificates_use_two_column_compact_mobile_grid_and_render_modals()
    {
        $cert = CertificatesModel::create([
            'name' => 'AWS Certified Developer',
            'holder_name' => 'Nurhasan',
            'organizer_name' => 'Amazon Web Services',
            'credential_id' => 'AWS-DEV-001',
            'issued_at' => '2026-08-01',
            'file_path' => 'certificates/aws-dev.pdf',
            'is_pinned' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6', false)
            ->assertSee("data-cert-card-id=\"{$cert->id}\"", false)
            ->assertSee("id=\"certificate-modal-{$cert->id}\"", false)
            ->assertSee('AWS Certified Developer')
            ->assertSee('Amazon Web Services')
            ->assertSee('AWS-DEV-001');
    }

    public function test_landing_page_isolates_projects_and_certificates_into_islands_with_aggregated_counts_and_optimistic_tabs()
    {
        Project::create([
            'title' => 'Portfolio Web',
            'sector' => 'Website',
            'brief' => 'Web app.',
            'tech_stack' => ['Laravel'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        Project::create([
            'title' => 'Companion Mobile',
            'sector' => 'Mobile App',
            'brief' => 'Mobile app.',
            'tech_stack' => ['Flutter'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        Project::create([
            'title' => 'Vision Assistant',
            'sector' => 'AI Applications',
            'brief' => 'AI app.',
            'tech_stack' => ['Python'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        Project::create([
            'title' => 'CLI Runner',
            'sector' => 'Automation',
            'brief' => 'CLI tool.',
            'tech_stack' => ['Go'],
            'deployment_date' => '2026-07-01',
            'status' => 'done',
            'is_pinned' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('FRAGMENT:type=island|name=projects', false)
            ->assertSee('FRAGMENT:type=island|name=certificates', false)
            ->assertSee('pendingSector', false)
            ->assertSee('data-active="true"', false);

        $component = Livewire::test(LandingPage::class);

        $this->assertSame([
            'all' => 4,
            'web_mobile' => 2,
            'ai' => 1,
            'other' => 1,
        ], $component->instance()->projectCounts);
    }
}
