@extends('layouts.app')
@section('title', 'Our Services - ' . ($profile->company_name ?? 'TechnoVision'))
@section('content')
    <!-- Page Header -->
    <section class="hero-section">
        <div class="holographic-grid"></div>
        
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <h1 class="fw-bold" data-aos="fade-up" style="background: var(--holographic); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Our Services
                    </h1>
                    <p class="lead" data-aos="fade-up" data-aos-delay="200">
                        Innovative technology solutions for your business
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Services List -->
    <section class="section">
        <div class="container">
            <div class="row g-4">
                @forelse($services as $service)
                    <div class="col-12" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="holographic-card">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    @if($service->image)
                                        <img src="{{ asset('storage/' . $service->image) }}" class="img-fluid h-100 w-100" alt="{{ $service->title }}" style="object-fit: cover;">
                                    @else
                                        <div class="h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, rgba(0, 245, 255, 0.1), rgba(131, 56, 236, 0.1));">
                                            <i class="bi bi-cpu" style="font-size: 5rem; color: var(--accent);"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body p-4">
                                        <h3 class="card-title">{{ $service->title }}</h3>
                                        <div class="card-text">{!! htmlspecialchars_decode($service->description, ENT_QUOTES) !!}</div>
                                        <div class="mt-4">
                                            <a href="{{ route('services.show', $service->id) }}" class="holographic-btn">
                                                View Details <i class="bi bi-arrow-right-circle ms-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center" data-aos="fade-up">
                        <div class="holographic-card p-5">
                            <i class="bi bi-inbox" style="font-size: 4rem; color: var(--accent); margin-bottom: 20px;"></i>
                            <h3>No Services Available</h3>
                            <p class="text-muted">Our services are being prepared for launch</p>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <div class="text-center mt-5">
                <a href="{{ route('home') }}" class="holographic-btn">
                    <i class="bi bi-arrow-left me-2"></i> Back to Home
                </a>
            </div>
        </div>
    </section>
@endsection