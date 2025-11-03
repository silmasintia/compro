@extends('layouts.app')
@section('title', 'Company Profile - ' . ($profile->company_name ?? 'TechnoVision'))

@push('styles')
    <style>
        /* Style untuk Hero Section dengan background dinamis */
        .hero-section-dynamic {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        /* Overlay gelap agar teks tetap terbaca */
        .hero-section-dynamic::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.4); /* Sesuaikan opasitas */
            z-index: 1;
        }
        
        /* Pastikan konten di atas overlay */
        .hero-section-dynamic .container {
            position: relative;
            z-index: 2;
        }
    </style>
@endpush

@section('content')
    <section class="hero-section" style="min-height: 50vh;">
        <div class="holographic-grid"></div>

        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-12 text-center">
                    <h1 class="display-3 fw-bold" data-aos="fade-up"
                        style="background: var(--holographic); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Company Profile
                    </h1>
                    <p class="lead" data-aos="fade-up" data-aos-delay="200">
                        Discover our innovative solutions
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="holographic-card" data-aos="fade-up">
                        <div class="card-body p-4 p-md-5">
                            <div class="row align-items-center mb-5">
                                <div class="col-md-4 text-center mb-4 mb-md-0">
                                    <img src="{{ ($profile && $profile->logo) ? asset('storage/' . $profile->logo) : asset('assets/logo-default.png') }}" 
                                         alt="Company Logo" class="img-fluid rounded"
                                         style="max-height: 200px; filter: drop-shadow(0 0 20px rgba(0, 245, 255, 0.5));">
                                </div>
                                <div class="col-md-8">
                                    <h2 class="mb-3"
                                        style="background: var(--holographic); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                        {{ $profile->company_name ?? 'TechnoVision' }}</h2>
                                    
                                    <div class="lead">{!! $profile->about ?? 'Company description not available' !!}</div>
                                </div>
                            </div>

                            <hr style="border-color: var(--glass-border); margin: 40px 0;">

                            <h3 class="mb-4"
                                style="background: var(--holographic); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                Contact Information</h3>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="holographic-card p-4">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="icon-box me-3"
                                                style="background: var(--glass); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-geo-alt fs-4" style="color: var(--accent);"></i>
                                            </div>
                                            <div>
                                                <h5>Office Address</h5>
                                                <p>{{ $profile->address ?? 'Address not available' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="holographic-card p-4">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="icon-box me-3"
                                                style="background: var(--glass); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-envelope fs-4" style="color: var(--accent);"></i>
                                            </div>
                                            <div>
                                                <h5>Email Address</h5>
                                                <a href="mailto:{{ $profile->email ?? '' }}"
                                                    style="color: var(--accent);">{{ $profile->email ?? 'Email not available' }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="holographic-card p-4">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="icon-box me-3"
                                                style="background: var(--glass); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-telephone fs-4" style="color: var(--accent);"></i>
                                            </div>
                                            <div>
                                                <h5>Phone Number</h5>
                                                <a href="tel:{{ $profile->phone ?? '' }}"
                                                    style="color: var(--accent);">{{ $profile->phone ?? 'Phone not available' }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="holographic-card p-4">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="icon-box me-3"
                                                style="background: var(--glass); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-globe fs-4" style="color: var(--accent);"></i>
                                            </div>
                                            <div>
                                                <h5>Website</h5>
                                                <a href="#"
                                                    style="color: var(--accent);">www.{{ $profile->company_name ?? 'technovision' }}.com</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('home') }}" class="holographic-btn">
                    <i class="bi bi-arrow-left me-2"></i> Back to Home
                </a>
            </div>
        </div>
    </section>
@endsection
