<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TechnoVision - Tech Solutions')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <div class="theme-toggle" id="theme-toggle">
        <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
    </div>

    <div class="holographic-float" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
    <div class="holographic-float" style="top: 60%; right: 15%; animation-delay: 2s;"></div>
    <div class="holographic-float" style="bottom: 30%; left: 20%; animation-delay: 4s;"></div>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
      {{ $profile->company_name ?? 'TechnoVision' }}
    </a>
    <button 
      class="navbar-toggler" 
      type="button" 
      data-bs-toggle="collapse" 
      data-bs-target="#navbarNav" 
      aria-controls="navbarNav" 
      aria-expanded="false" 
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
        </li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#profile">Profile</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('services*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#reasons">Reason</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#testimonials">Testimonials</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>{{ $profile->company_name ?? 'TechnoVision' }}</h5>
                    <p>{!! htmlspecialchars_decode($profile->about, ENT_QUOTES) !!}</p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('home') }}#profile">Profile</a></li>
                        <li><a href="{{ route('services.index') }}">Services</a></li>
                        <li><a href="{{ route('home') }}#reasons">Reason</a></li>
                        <li><a href="{{ route('home') }}#testimonials">Testimonials</a></li>
                        <li><a href="{{ route('home') }}#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Services</h5>
                    <ul class="list-unstyled footer-links">
                        @if (isset($services))
                            @foreach ($services->take(3) as $service)
                                <li><a href="{{ route('services.show', $service->id) }}">{{ $service->title }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Contact</h5>
                    <div class="contact-item">
                        <i class="bi bi-geo-alt"></i>
                        <span>{{ $profile->address ?? 'Address not available' }}</span>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <a href="mailto:{{ $profile->email ?? '' }}">{{ $profile->email ?? 'Email not available' }}</a>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-telephone"></i>
                        <a href="tel:{{ $profile->phone ?? '' }}">{{ $profile->phone ?? 'Phone not available' }}</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ $profile->company_name ?? 'TechnoVision' }}. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/home.js') }}"></script>
</body>

</html>