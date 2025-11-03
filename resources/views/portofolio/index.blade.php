@extends('layouts.app')
@section('title', 'Portfolio - ' . ($profile->company_name ?? 'TechnoVision'))
@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="holographic-grid"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content" data-aos="fade-up">
                        <h1>Our Portfolio</h1>
                        <p class="lead">Explore our latest projects and success stories that showcase our expertise and innovation.</p>
                        <a href="#featured-projects" class="holographic-btn">Featured Projects</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center" data-aos="fade-left">
                        {{-- <img src="{{ asset('assets/portfolio-hero.svg') }}" alt="Portfolio" class="img-fluid"> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Featured Projects Section -->
    <section id="featured-projects" class="section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2>Featured Projects</h2>
                <p>Take a look at some of our most notable work that has made a significant impact.</p>
            </div>
            
            <div class="row g-4">
                @foreach ($featuredProjects as $project)
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="holographic-card">
                            @if ($project->image)
                                <img src="{{ $project->image }}" class="card-img-top" alt="{{ $project->title }}">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 220px;">
                                    <i class="bi bi-image" style="font-size: 3rem; color: var(--text-dim);"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h3 class="card-title">{{ $project->title }}</h3>
                                <p class="card-text">{{ \Illuminate\Support\Str::limit($project->description, 100) }}</p>
                                <a href="{{ route('portfolio.show', $project->id) }}" class="btn">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- All Projects Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2>All Projects</h2>
                <p>Browse through our complete portfolio to see the full range of our capabilities.</p>
            </div>
            
            <div class="row g-4">
                @foreach ($projects as $project)
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <div class="holographic-card">
                            @if ($project->image)
                                <img src="{{ $project->image }}" class="card-img-top" alt="{{ $project->title }}">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 220px;">
                                    <i class="bi bi-image" style="font-size: 3rem; color: var(--text-dim);"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h3 class="card-title">{{ $project->title }}</h3>
                                <p class="card-text">{{ \Illuminate\Support\Str::limit($project->description, 100) }}</p>
                                <a href="{{ route('portfolio.show', $project->id) }}" class="btn">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection