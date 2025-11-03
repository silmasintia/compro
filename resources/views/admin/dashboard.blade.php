@extends('layouts.admin')
@section('title', 'Dashboard')

@push('styles')
<style>
  .testimonial-photo {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
  }
  
  .testimonial-photo-placeholder {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #e9ecef;
  }
</style>
@endpush

@section('content')
<!-- Content Header -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<!-- Main content -->
<div class="content">
  <div class="container-fluid">

    <!-- STATISTIK CARDS -->
    <div class="d-flex justify-content-between flex-wrap">
      <!-- Card Profile -->
      <div class="small-box bg-info flex-fill mx-1">
        <div class="inner">
          <h3>{{ App\Models\Profile::count() }}</h3>
          <p>Profile</p>
        </div>
        <div class="icon">
          <i class="fas fa-user"></i>
        </div>
        <a href="{{ route('admin.profile.index') }}" class="small-box-footer">
          More info <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>

      <!-- Card Services -->
      <div class="small-box bg-success flex-fill mx-1">
        <div class="inner">
          <h3>{{ App\Models\Service::count() }}</h3>
          <p>Services</p>
        </div>
        <div class="icon">
          <i class="fas fa-briefcase"></i>
        </div>
        <a href="{{ route('admin.service.index') }}" class="small-box-footer">
          More info <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>

      <!-- Card Sliders -->
      <div class="small-box bg-primary flex-fill mx-1">
        <div class="inner">
          <h3>{{ App\Models\Slider::count() }}</h3>
          <p>Sliders</p>
        </div>
        <div class="icon">
          <i class="fas fa-images"></i>
        </div>
        <a href="{{ route('admin.sliders.index') }}" class="small-box-footer">
          More info <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>

      <!-- Card Reason -->
      <div class="small-box bg-warning flex-fill mx-1">
        <div class="inner">
          <h3>{{ App\Models\Reason::count() }}</h3>
          <p>Reasons</p>
        </div>
        <div class="icon">
          <i class="fas fa-star"></i>
        </div>
        <a href="{{ route('admin.reason.index') }}" class="small-box-footer">
          More info <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>

      <!-- Card Testimonials -->
      <div class="small-box bg-danger flex-fill mx-1">
        <div class="inner">
          <h3>{{ App\Models\Testimonial::count() }}</h3>
          <p>Testimonials</p>
        </div>
        <div class="icon">
          <i class="fas fa-comments"></i>
        </div>
        <a href="{{ route('admin.testimonial.index') }}" class="small-box-footer">
          More info <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>

      <!-- Card FAQ -->
      <div class="small-box bg-secondary flex-fill mx-1">
        <div class="inner">
          <h3>{{ App\Models\Faq::count() }}</h3>
          <p>FAQ</p>
        </div>
        <div class="icon">
          <i class="fas fa-question-circle"></i>
        </div>
        <a href="{{ route('admin.faq.index') }}" class="small-box-footer">
          More info <i class="fas fa-arrow-circle-right"></i>
        </a>
      </div>
    </div>

    <!-- GRAFIK -->
    <div class="row">
      <!-- Grafik Pertumbuhan Konten -->
      <div class="col-md-8">
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">
                <i class="fas fa-chart-line mr-2"></i>Pertumbuhan Konten (6 Bulan Terakhir)
              </h3>
              <div class="card-tools">
                <a href="#" class="btn btn-tool btn-sm">
                  <i class="fas fa-download"></i>
                </a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="position-relative" style="height: 300px;">
              <canvas id="contentGrowthChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Grafik Distribusi Rating -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header border-0">
            <h3 class="card-title">
              <i class="fas fa-star mr-2"></i>Distribusi Rating
            </h3>
          </div>
          <div class="card-body">
            <div class="position-relative" style="height: 300px;">
              <canvas id="ratingDistributionChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- GRAFIK PERBANDINGAN KONTEN & TESTIMONIAL -->
    <div class="row align-items-stretch">
      <!-- Grafik Perbandingan Konten -->
      <div class="col-md-6 d-flex">
        <div class="card flex-fill">
          <div class="card-header border-0">
            <h3 class="card-title">
              <i class="fas fa-chart-pie mr-2"></i>Perbandingan Jumlah Konten
            </h3>
          </div>
          <div class="card-body">
            <div class="position-relative h-100">
              <canvas id="contentComparisonChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Latest Testimonials -->
      <div class="col-md-6 d-flex">
        <div class="card flex-fill">
          <div class="card-header border-0">
            <h3 class="card-title">
              <i class="fas fa-comments mr-2"></i>Latest Testimonials
            </h3>
            <div class="card-tools">
              <a href="{{ route('admin.testimonial.index') }}" class="btn btn-tool btn-sm">
                <i class="fas fa-list"></i> View All
              </a>
            </div>
          </div>
          <div class="card-body p-0">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Photo</th>
                  <th>Name</th>
                  <th>Rating</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                @foreach($latestTestimonials as $testimonial)
                  <tr>
                    <td>
                      @if($testimonial->photo)
                        <img src="{{ asset('storage/' . $testimonial->photo) }}" 
                             class="testimonial-photo elevation-2" 
                             alt="{{ $testimonial->name }}"
                             onerror="this.src='https://via.placeholder.com/40';">
                      @else
                        <div class="testimonial-photo-placeholder elevation-2">
                          <i class="fas fa-user text-gray-500"></i>
                        </div>
                      @endif
                    </td>
                    <td>{{ $testimonial->name }}</td>
                    <td>
                      @for($i = 1; $i <= 5; $i++)
                        @if($i <= $testimonial->rating)
                          <i class="fas fa-star text-yellow"></i>
                        @else
                          <i class="far fa-star text-yellow"></i>
                        @endif
                      @endfor
                    </td>
                    <td>{{ optional($testimonial->created_at)->format('d M Y') ?? 'N/A' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- RECENT DATA TABLE/LIST -->
    <div class="row align-items-stretch">
      <!-- Latest FAQ -->
      <div class="col-md-6 d-flex">
        <div class="card flex-fill">
          <div class="card-header border-0">
            <h3 class="card-title">
              <i class="fas fa-question-circle mr-2"></i>Latest FAQ
            </h3>
            <div class="card-tools">
              <a href="{{ route('admin.faq.index') }}" class="btn btn-tool btn-sm">
                <i class="fas fa-list"></i> View All
              </a>
            </div>
          </div>
          <div class="card-body p-0">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Question</th>
                  <th>Created</th>
                </tr>
              </thead>
              <tbody>
                @foreach($latestFaqs as $faq)
                  <tr>
                    <td>{{ Str::limit($faq->question, 40) }}</td>
                    <td>{{ optional($faq->created_at)->format('d M Y') ?? 'N/A' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Latest Services -->
      <div class="col-md-6 d-flex">
        <div class="card flex-fill">
          <div class="card-header border-0">
            <h3 class="card-title">
              <i class="fas fa-briefcase mr-2"></i>Latest Services
            </h3>
            <div class="card-tools">
              <a href="{{ route('admin.service.index') }}" class="btn btn-tool btn-sm">
                <i class="fas fa-list"></i> View All
              </a>
            </div>
          </div>
          <div class="card-body p-0">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Created</th>
                </tr>
              </thead>
              <tbody>
                @foreach($latestServices as $service)
                  <tr>
                    <td>{{ $service->title }}</td>
                    <td>{{ optional($service->created_at)->format('d M Y') ?? 'N/A' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Grafik Pertumbuhan Konten
    var contentGrowthCtx = document.getElementById('contentGrowthChart').getContext('2d');
    new Chart(contentGrowthCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [
          {
            label: 'Services',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            borderColor: 'rgba(0, 123, 255, 0.8)',
            data: [5, 8, 12, 15, 18, {{ App\Models\Service::count() }}],
            fill: true
          },
          {
            label: 'Testimonials',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            borderColor: 'rgba(220, 53, 69, 0.8)',
            data: [3, 7, 10, 14, 20, {{ App\Models\Testimonial::count() }}],
            fill: true
          },
          {
            label: 'FAQ',
            backgroundColor: 'rgba(108, 117, 125, 0.1)',
            borderColor: 'rgba(108, 117, 125, 0.8)',
            data: [2, 5, 8, 12, 15, {{ App\Models\Faq::count() }}],
            fill: true
          }
        ]
      },
      options: {
        maintainAspectRatio: false,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });

    // Grafik Distribusi Rating
    var ratingDistributionCtx = document.getElementById('ratingDistributionChart').getContext('2d');
    new Chart(ratingDistributionCtx, {
      type: 'doughnut',
      data: {
        labels: ['5 Stars', '4 Stars', '3 Stars', '2 Stars', '1 Star'],
        datasets: [{
          data: [
            {{ App\Models\Testimonial::where('rating', 5)->count() }},
            {{ App\Models\Testimonial::where('rating', 4)->count() }},
            {{ App\Models\Testimonial::where('rating', 3)->count() }},
            {{ App\Models\Testimonial::where('rating', 2)->count() }},
            {{ App\Models\Testimonial::where('rating', 1)->count() }}
          ],
          backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#fd7e14', '#dc3545']
        }]
      },
      options: {
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
      }
    });

    // Grafik Perbandingan Konten
    var contentComparisonCtx = document.getElementById('contentComparisonChart').getContext('2d');
    new Chart(contentComparisonCtx, {
      type: 'pie',
      data: {
        labels: ['Services', 'Sliders', 'Testimonials', 'FAQ', 'Reasons'],
        datasets: [{
          data: [
            {{ App\Models\Service::count() }},
            {{ App\Models\Slider::count() }},
            {{ App\Models\Testimonial::count() }},
            {{ App\Models\Faq::count() }},
            {{ App\Models\Reason::count() }}
          ],
          backgroundColor: ['#28a745','#007bff','#dc3545','#6c757d','#ffc107']
        }]
      },
      options: {
        maintainAspectRatio: false,
        plugins: { legend: { position: 'right' } }
      }
    });
  });
</script>
@endpush