@extends('layouts.app')
@section('title', 'Contact Us - ' . ($profile->company_name ?? 'TechnoVision'))
@section('content')
    <!-- Page Header -->
    <section class="hero-section" style="min-height: 50vh;">
        <div class="holographic-grid"></div>
        
        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-12 text-center">
                    <h1 class="display-3 fw-bold" data-aos="fade-up" style="background: var(--holographic); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Contact Us
                    </h1>
                    <p class="lead" data-aos="fade-up" data-aos-delay="200">
                        Get in touch with our team
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Contact Content -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="contact-form-container" data-aos="fade-up">
                        <div class="contact-form-header">
                            <h2>Send us a message</h2>
                            <p>We'll respond as soon as possible</p>
                        </div>
                        
                        @if(session('success'))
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
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="contact-info-section">
                <div class="row g-4">
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Location</h3>
                                <p>{{ $profile->address ?? 'Address not available' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Email</h3>
                                <p><a href="mailto:{{ $profile->email ?? '' }}">{{ $profile->email ?? 'Email not available' }}</a></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Phone</h3>
                                <p><a href="tel:{{ $profile->phone ?? '' }}">{{ $profile->phone ?? 'Phone not available' }}</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Map Section -->
            <div class="map-section" data-aos="fade-up" data-aos-delay="400">
                <div class="map-container">
                    <div class="map-header">
                        <h3>Find Us</h3>
                        <p>{{ $profile->company_name ?? 'TechnoVision' }}</p>
                    </div>
                    <div class="map-placeholder">
                        <div class="map-content">
                            <div class="map-marker">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <h4>{{ $profile->company_name ?? 'TechnoVision' }}</h4>
                            <p>{{ $profile->address ?? 'Address not available' }}</p>
                            <a href="#" class="directions-btn">Get Directions</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Back to Home Button -->
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('home') }}" class="holographic-btn">
                    <i class="bi bi-house-door me-2"></i> Back to Home
                </a>
            </div>
        </div>
    </section>
@endsection