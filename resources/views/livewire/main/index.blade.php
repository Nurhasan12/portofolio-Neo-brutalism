<div class="landing-page-root" wire:poll.5000ms>
    <!-- HERO SECTION: THE MASTHEAD -->
    @include('livewire.main.profil')

    <!-- COMBAT RECORD (EXPERIENCE) -->
    @include('livewire.main.experience')

    <!-- LATEST ISSUES (PROJECTS) -->
    @include('livewire.main.projects')

    <!-- THE ARSENAL (SKILLS) -->
    @include('livewire.main.skill')

    <!-- WANTED: EDUCATION SECTION -->
    @include('livewire.main.education')

    <!-- TOP SECRET CREDENTIALS SECTION -->
    @include('livewire.main.credentials')

    <!-- NEWSPAPER INTERVIEW (TESTIMONIALS) -->
    @include('livewire.main.testimonials')

    <!-- CLASSIFIED ADS (PRICING) SECTION -->
    @include('livewire.main.pricing')

    <!-- CLASSIFIED INQUIRY (CONTACT) -->
    @include('livewire.main.contacts')

    <!-- ARCHIVE (CLASSIFIED MISSIONS) -->
    @include('livewire.main.missions')
</div>
