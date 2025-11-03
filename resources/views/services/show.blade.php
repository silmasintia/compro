@extends('layouts.app')
@section('title', $service->title . ' - ' . ($profile->company_name ?? 'TechnoVision'))
@section('content')
    <!-- Page Header -->
    <section class="hero-section">
        <div class="holographic-grid"></div>
        
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <h1 class="fw-bold" data-aos="fade-up" style="background: var(--holographic); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        {{ $service->title }}
                    </h1>
                    <p class="lead" data-aos="fade-up" data-aos-delay="200">
                        Service details
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Service Detail -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="holographic-card overflow-hidden" data-aos="fade-up">
                        <div class="row g-0">
                            <div class="col-lg-5">
                                @if($service->image)
                                    <img src="{{ asset('storage/' . $service->image) }}" class="img-fluid h-100 w-100" alt="{{ $service->title }}" style="object-fit: cover;">
                                @else
                                    <div class="h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(139, 92, 246, 0.1)); min-height: 400px;">
                                        <i class="bi bi-cpu" style="font-size: 6rem; color: var(--accent);"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-lg-7">
                                <div class="card-body p-4 p-md-5">
                                    <h2 class="mb-4" style="background: var(--holographic); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Service Overview</h2>
                                    <div style="font-size: 1.1rem; line-height: 1.8;">
                                        {!! htmlspecialchars_decode($service->description, ENT_QUOTES) !!}
                                    </div>
                                    
                                    <div class="mt-5 d-flex flex-wrap gap-3">
                                        <a href="{{ route('services.index') }}" class="holographic-btn">
                                            <i class="bi bi-arrow-left me-2"></i> Back to Services
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection