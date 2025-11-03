@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-light text-dark text-center py-5">
  <div class="container">
    <h1 class="display-4 fw-bold">{{ $profile->company_name }}</h1>
    <p class="lead">{{ $profile->description }}</p>
    @if($profile->logo)
      <img src="{{ asset('storage/'.$profile->logo) }}" alt="Logo" class="img-fluid my-3" style="max-height: 150px;">
    @endif
  </div>
</section>

<!-- Profile Section -->
<section id="profile" class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2>About Us</h2>
        <p>{{ $profile->description }}</p>
      </div>
      <div class="col-md-6">
        @if($profile->logo)
          <img src="{{ asset('storage/'.$profile->logo) }}" class="img-fluid rounded" alt="Company Logo">
        @endif
      </div>
    </div>
  </div>
</section>

<!-- Services Section -->
<section id="services" class="bg-light py-5">
  <div class="container text-center">
    <h2 class="mb-4">Our Services</h2>
    <div class="row">
      @foreach($services as $service)
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title">{{ $service->title }}</h5>
              <p class="card-text">{{ $service->description }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
