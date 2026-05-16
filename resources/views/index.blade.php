@extends('layouts.main')
@section('title', 'Home | The Portfolio of Nurhasan')

@section('content')
    <!-- HERO SECTION: THE MASTHEAD -->
    @include('pages.main.index')

    <!-- COMBAT RECORD (EXPERIENCE) -->
    @include('pages.main.experience')

    <!-- THE ARSENAL (SKILLS) -->
    @include('pages.main.skill')

    <!-- LATEST ISSUES (PROJECTS) -->
    @include('pages.main.projects')

    <!-- WANTED: EDUCATION SECTION -->
    @include('pages.main.education')

    <!-- TOP SECRET CREDENTIALS SECTION -->
    @include('pages.main.credentials')

    <!-- NEWSPAPER INTERVIEW (TESTIMONIALS) -->
    @include('pages.main.testimonials')

    <!-- CLASSIFIED ADS (PRICING) SECTION -->
    @include('pages.main.pricing')

    <!-- CLASSIFIED INQUIRY (CONTACT) -->
    @include('pages.main.contacts')

    <!-- ARCHIVE (CLASSIFIED MISSIONS) -->
    @include('pages.main.missions')
@endsection
