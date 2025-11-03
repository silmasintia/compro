@extends('layouts.app')
@section('title', $project->title . ' - Portfolio - ' . ($profile->company_name ?? 'TechnoVision'))
@section('content')
    <!-- Project Header -->
    <section class="hero-section" style="min-height: 60vh;">
        <div class="holographic-grid"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="hero-content" data-aos="fade-up">
                        <h1>{{ $project->title }}</h1>
                        <p class="lead">{{ $project->description }}</p>
                        @if($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" class="holographic-btn">Visit Project</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Project Details Section -->
    <section class="section">
        <div class="container">
            <div class="section-header text-center mb-5" data-aos="fade-up">
                <h2>Project Details</h2>
            </div>
            
            <div class="project-details-container">
                <div class="row">
                    <div class="col-lg-8" data-aos="fade-right">
                        <!-- Project Overview -->
                        <div class="project-overview mb-4">
                            <h3 class="mb-3">Project Overview</h3>
                            <div class="overview-content">
                                <p>{{ $project->description }}</p>
                            </div>
                        </div>
                        
                        <!-- Project Image -->
                        <div class="project-image mb-4">
                            @if($project->image)
                                <img src="{{ $project->image }}" class="img-fluid rounded-4 shadow" alt="{{ $project->title }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light rounded-4" style="height: 400px;">
                                    <i class="bi bi-image" style="font-size: 5rem; color: var(--text-dim);"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-lg-4" data-aos="fade-left">
                        <div class="project-sidebar">
                            <div class="holographic-card mb-4">
                                <div class="card-body">
                                    <h3 class="mb-4">Project Information</h3>
                                    <ul class="list-unstyled project-details-list">
                                        @if($project->client)
                                            <li class="mb-3">
                                                <div class="detail-item">
                                                    <i class="bi bi-building"></i>
                                                    <div>
                                                        <strong>Client</strong>
                                                        <p>{{ $project->client }}</p>
                                                    </div>
                                                </div>
                                            </li>
                                        @endif
                                        @if($project->project_date)
                                            <li class="mb-3">
                                                <div class="detail-item">
                                                    <i class="bi bi-calendar3"></i>
                                                    <div>
                                                        <strong>Date</strong>
                                                        <p>{{ $project->project_date->format('F d, Y') }}</p>
                                                    </div>
                                                </div>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            
                            @if($project->project_url)
                                <div class="holographic-card">
                                    <div class="card-body">
                                        <h3 class="mb-4">Project Link</h3>
                                        <a href="{{ $project->project_url }}" target="_blank" class="btn w-100">
                                            <i class="bi bi-box-arrow-up-right me-2"></i>
                                            Visit Website
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Related Projects Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);">
        <div class="container">
            <div class="section-header text-center mb-5" data-aos="fade-up">
                <h2>Related Projects</h2>
                <p>Check out other projects that might interest you.</p>
            </div>
            
            <div class="row g-4">
                @foreach($relatedProjects as $relatedProject)
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="holographic-card">
                            @if($relatedProject->image)
                                <img src="{{ $relatedProject->image }}" class="card-img-top" alt="{{ $relatedProject->title }}">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 220px;">
                                    <i class="bi bi-image" style="font-size: 3rem; color: var(--text-dim);"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h3 class="card-title">{{ $relatedProject->title }}</h3>
                                <p class="card-text">{{ \Illuminate\Support\Str::limit($relatedProject->description, 100) }}</p>
                                <a href="{{ route('portfolio.show', $relatedProject->id) }}" class="btn">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection