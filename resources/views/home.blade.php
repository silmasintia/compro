@extends('layouts.app')
@section('title', 'Home - ' . ($profile->company_name ?? 'TechnoVision'))
@section('content')
<!-- Hero Section with Slider -->
<section id="home" class="hero">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            @foreach ($sliders as $index => $slider)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}"
                    class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                    aria-label="Slide {{ $index + 1 }}">
                </button>
            @endforeach
        </div>
        
        <div class="carousel-inner">
            @foreach ($sliders as $index => $slider)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <div class="hero-container">
                        <div class="hero-grid">
                            <div class="hero-content">
                                @if ($slider->badge_text)
                                    <div class="hero-badge">
                                        <i class="bi bi-star-fill"></i>
                                        {{ $slider->badge_text }}
                                    </div>
                                @endif
                                
                                <h1 class="hero-title">
                                    <span class="gradient">{!! $slider->title !!}</span>
                                </h1>
                                
                                <p class="hero-description">
                                    {!! htmlspecialchars_decode($slider->description, ENT_QUOTES) !!}
                                </p>
                                
                                @if ($slider->button_text && $slider->button_url)
                                    <div class="hero-actions">
                                        <a href="{{ $slider->button_url }}" class="btn btn-primary">
                                            {{ $slider->button_text }}
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                        <a href="#services" class="btn btn-secondary">
                                            Our Services
                                            <i class="fas fa-arrow-down"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="hero-visual">
                                <div class="hero-image-container">
                                    @if ($slider->image)
                                        <div class="hero-image-wrapper">
                                            <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}">
                                        </div>
                                    @else
                                        <div class="hero-placeholder-content">
                                            <i class="bi bi-cpu"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Profile Section -->
<section id="profile" class="section profile-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Company Profile</h2>
            <p>Learn more about our company and what we stand for</p>
        </div>
        <div class="profile-content">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="profile-image-container">
                        <div class="profile-image">
                            @if ($profile->logo)
                                <img src="{{ asset('storage/' . $profile->logo) }}"
                                    alt="{{ $profile->company_name }}">
                            @else
                                <div class="profile-placeholder">
                                    <i class="bi bi-building"></i>
                                </div>
                            @endif
                        </div>
                        <div class="profile-shapes">
                            <div class="shape shape-1"></div>
                            <div class="shape shape-2"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="profile-info">
                        <div class="company-name">
                            <h3>{{ $profile->company_name ?? 'TechnoVision' }}</h3>
                            <div class="company-tagline">{{ $profile->tagline ?? 'Innovation Through Technology' }}
                            </div>
                        </div>
                        <div class="company-description">
                            {!! htmlspecialchars_decode($profile->about, ENT_QUOTES) !!}
                        </div>
                        <div class="company-details">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div class="detail-text">
                                    <h4>Address</h4>
                                    <p>{{ $profile->address ?? 'Address not available' }}</p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div class="detail-text">
                                    <h4>Email</h4>
                                    <p><a
                                            href="mailto:{{ $profile->email ?? '' }}">{{ $profile->email ?? 'Email not available' }}</a>
                                    </p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div class="detail-text">
                                    <h4>Phone</h4>
                                    <p><a
                                            href="tel:{{ $profile->phone ?? '' }}">{{ $profile->phone ?? 'Phone not available' }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Our Services</h2>
            <p>Innovative technology solutions for your business</p>
        </div>
        <div class="row g-4">
            @forelse($services->take(6) as $service)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="holographic-card">
                        @if ($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top"
                                alt="{{ $service->title }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center"
                                style="height: 220px; background: linear-gradient(135deg, rgba(var(--accent-rgb), 0.1), rgba(var(--purple-rgb), 0.1));">
                                <i class="bi bi-cpu" style="font-size: 5rem; color: var(--accent);"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $service->title }}</h5>
                            <p class="card-text">{!! htmlspecialchars_decode($service->description) !!}</p>
                            <a href="{{ route('services.show', $service->id) }}" class="btn">
                                Learn More <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center" data-aos="fade-up">
                    <div class="holographic-card p-5">
                        <i class="bi bi-inbox"
                            style="font-size: 4rem; color: var(--accent); margin-bottom: 20px;"></i>
                        <h3>Services Coming Soon</h3>
                        <p class="text-muted">Our innovative services are being prepared for launch</p>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('services.index') }}" class="holographic-btn">
                View All Services <i class="bi bi-grid-3x3-gap ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Reasons Section -->
<section id="reasons" class="section reasons-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Why Choose Us</h2>
            <p>Discover the reasons that make us the perfect technology partner</p>
        </div>
        <div class="reasons-timeline" data-aos="fade-up">
            @forelse($reasons as $index => $reason)
                <div class="reasons-timeline-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="reasons-timeline-marker">
                        <div class="reasons-timeline-icon">
                            <i class="{{ $reason->icon }}"></i>
                        </div>
                    </div>
                    <div class="reasons-timeline-content @if ($index % 2 == 0) left @else right @endif">
                        <div class="reason-card">
                            <div class="reason-content">
                                <h3>{{ $reason->title }}</h3>
                                <h4>{{ $reason->subtitle }}</h4>
                                <p>{!! htmlspecialchars_decode($reason->description, ENT_QUOTES) !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="reasons-timeline-item" data-aos="fade-up">
                    <div class="reasons-timeline-marker">
                        <div class="reasons-timeline-icon">
                            <i class="bi bi-star"></i>
                        </div>
                    </div>
                    <div class="reasons-timeline-content left">
                        <div class="reason-card">
                            <div class="reason-content">
                                <h3>Reasons Coming Soon</h3>
                                <h4>Stay Tuned</h4>
                                <p>Our unique value propositions are being prepared</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="section testimonials-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Client Testimonials</h2>
            <p>Hear what our clients say about our services</p>
        </div>
        <div class="testimonials-wrapper" data-aos="fade-up">
            <div class="testimonials-slider">
                <div class="row g-4">
                    @forelse($testimonials->where('is_active', true) as $testimonial)
                        <div class="col-md-6 col-lg-4 testimonial-item">
                            <div class="creative-testimonial-card">
                                <div class="testimonial-quote-mark">
                                    <i class="bi bi-quote"></i>
                                </div>
                                <div class="testimonial-content">
                                    <p>{!! htmlspecialchars_decode($testimonial->message, ENT_QUOTES) !!}</p>
                                </div>
                                <div class="testimonial-author">
                                    @if ($testimonial->photo)
                                        <img src="{{ asset('storage/' . $testimonial->photo) }}"
                                            alt="{{ $testimonial->name }}">
                                    @else
                                        <div class="testimonial-avatar">
                                            <i class="bi bi-person-circle"></i>
                                        </div>
                                    @endif
                                    <div class="testimonial-info">
                                        <h4>{{ $testimonial->name }}</h4>
                                        <div class="testimonial-rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $testimonial->rating)
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                @else
                                                    <i class="bi bi-star text-warning"></i>
                                                @endif
                                            @endfor
                                            <span class="small">({{ $testimonial->rating }}/5)</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="testimonial-shape"></div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <div class="creative-testimonial-card p-5">
                                <i class="bi bi-chat-square-quote"
                                    style="font-size: 4rem; color: var(--accent); margin-bottom: 20px;"></i>
                                <h3>Testimonials Coming Soon</h3>
                                <p class="text-muted">Our client reviews are being prepared</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            <!-- Testimonial Pagination -->
            <div class="testimonial-pagination">
                <button class="testimonial-nav-btn prev-btn" id="prev-testimonial">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <div class="testimonial-dots">
                    @for ($i = 0; $i < ceil($testimonials->where('is_active', true)->count() / 3); $i++)
                        <button class="dot {{ $i == 0 ? 'active' : '' }}" data-slide="{{ $i }}"></button>
                    @endfor
                </div>
                <button class="testimonial-nav-btn next-btn" id="next-testimonial">
                    <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Core Solutions Section -->
<section id="solutions" class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Core Solutions</h2>
            <p>Essential technologies for modern business growth</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="service-3d">
                    <div class="service-card-3d">
                        <div class="card-face card-front">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <h3>Integrasi Cloud</h3>
                            <p>Migrasi dan manajemen cloud yang mulus</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="service-3d">
                    <div class="service-card-3d">
                        <div class="card-face card-front">
                            <i class="bi bi-shield-lock"></i>
                            <h3>Keamanan Siber</h3>
                            <p>Perlindungan komprehensif untuk aset digital</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="service-3d">
                    <div class="service-card-3d">
                        <div class="card-face card-front">
                            <i class="bi bi-graph-up-arrow"></i>
                            <h3>Analitik Data</h3>
                            <p>Wawasan yang dapat ditindaklanjuti dari data bisnis</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="service-3d">
                    <div class="service-card-3d">
                        <div class="card-face card-front">
                            <i class="bi bi-robot"></i>
                            <h3>Otomatisasi</h3>
                            <p>Sederhanakan operasi dengan sistem cerdas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact & FAQ Section -->
<section id="contact" class="section contact-faq-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>Get In Touch</h2>
            <p>We'd love to hear from you</p>
        </div>
        <div class="row g-5">
            <!-- FAQ Section -->
            <div class="col-lg-6" data-aos="fade-up">
                <div class="faq-section">
                    <h3 class="faq-title">Frequently Asked Questions</h3>
                    <div class="faq-list">
                        @forelse($faqs as $index => $faq)
                            <div class="faq-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                                <div class="faq-question">
                                    <h4>{{ $faq->question }}</h4>
                                    <i class="bi bi-plus-lg"></i>
                                </div>
                                <div class="faq-answer">
                                    <p>{!! htmlspecialchars_decode($faq->answer, ENT_QUOTES) !!}</p>
                                </div>
                            </div>
                        @empty
                            <div class="faq-empty" data-aos="fade-up">
                                <i class="bi bi-question-circle"></i>
                                <h4>FAQ Coming Soon</h4>
                                <p>Our frequently asked questions are being prepared</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            <!-- Contact Form Section -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="creative-contact-form">
                    <div class="contact-form-header">
                        <h3>Send us a message</h3>
                        <p>We'll respond as soon as possible</p>
                    </div>
                    @if (session('success'))
                        <div class="success-message">
                            <div class="success-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div class="success-content">
                                <h4>Message Sent Successfully</h4>
                                <p>{{ session('success') }}</p>
                            </div>
                            <button type="button" class="message-close" data-bs-dismiss="alert">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    @endif
                    <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                        @csrf
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Name <span class="required">*</span></label>
                                <div class="input-container">
                                    <input type="text" id="name" name="name" class="form-input" required>
                                    <div class="input-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                </div>
                                @error('name')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <div class="input-container">
                                    <input type="email" id="email" name="email" class="form-input" required>
                                    <div class="input-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                </div>
                                @error('email')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group subject-field">
                                <label for="subject">Subject</label>
                                <div class="input-container">
                                    <input type="text" id="subject" name="subject" class="form-input">
                                    <div class="input-icon">
                                        <i class="bi bi-chat-text"></i>
                                    </div>
                                </div>
                                @error('subject')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group full-width">
                                <label for="message">Message <span class="required">*</span></label>
                                <div class="input-container">
                                    <textarea id="message" name="message" rows="5" class="form-input" required></textarea>
                                    <div class="input-icon textarea-icon">
                                        <i class="bi bi-chat-dots"></i>
                                    </div>
                                </div>
                                @error('message')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-submit">
                            <button type="submit" class="submit-btn">
                                <span class="btn-text">Send Message</span>
                                <span class="btn-icon">
                                    <i class="bi bi-send"></i>
                                </span>
                            </button>
                        </div>
                    </form>
                    <div class="contact-form-shape"></div>
                </div>
            </div>
        </div>
        <!-- Contact Cards -->
        <div class="contact-cards-container mt-5" data-aos="fade-up">
            <div class="row g-4">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="creative-contact-card">
                        <div class="card-icon-bg">
                            <div class="card-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                        </div>
                        <h3>Visit Us</h3>
                        <p>{{ $profile->address ?? 'Address not available' }}</p>
                        <div class="card-shape-1"></div>
                        <div class="card-shape-2"></div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="creative-contact-card">
                        <div class="card-icon-bg">
                            <div class="card-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                        </div>
                        <h3>Email Us</h3>
                        <p><a
                                href="mailto:{{ $profile->email ?? '' }}">{{ $profile->email ?? 'Email not available' }}</a>
                        </p>
                        <div class="card-shape-1"></div>
                        <div class="card-shape-2"></div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="creative-contact-card">
                        <div class="card-icon-bg">
                            <div class="card-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                        </div>
                        <h3>Call Us</h3>
                        <p><a
                                href="tel:{{ $profile->phone ?? '' }}">{{ $profile->phone ?? 'Phone not available' }}</a>
                        </p>
                        <div class="card-shape-1"></div>
                        <div class="card-shape-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection