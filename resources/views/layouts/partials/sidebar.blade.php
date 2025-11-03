  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="index3.html" class="brand-link">
          <img src="{{ asset('assets/logo-2.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
              style="opacity: .8">
          <span class="brand-text font-weight-light">{{ $profile->company_name }}</span>
      </a>
      <!-- Sidebar -->
      <div class="sidebar">
          <!-- Sidebar Menu -->
          <nav class="mt-2">
              <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                  data-accordion="false">

                  <li class="nav-item">
                      <a href="{{ route('admin.dashboard') }}"
                          class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-tachometer-alt"></i>
                          <p>
                              Dashboard
                          </p>
                      </a>
                  </li>

                  <li class="nav-header">Main Menu</li>
                  <li class="nav-item">
                      <a href="{{ route('admin.profile.index') }}"
                          class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                          <i class="nav-icon far fa-building"></i>
                          <p>
                              Profile
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('admin.service.index') }}"
                          class="nav-link {{ request()->routeIs('admin.service.*') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-laptop-code"></i>
                          <p>
                              Services
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('admin.sliders.index') }}"
                          class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-sliders-h"></i>
                          <p>
                              Slider
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('admin.reason.index') }}"
                          class="nav-link {{ request()->routeIs('admin.reason.*') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-check-circle"></i>
                          <p>
                              Reason
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('admin.testimonial.index') }}"
                          class="nav-link {{ request()->routeIs('admin.testimonial.*') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-comments"></i>
                          <p>
                              Testimonial
                          </p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('admin.faq.index') }}"
                          class="nav-link {{ request()->routeIs('admin.faq.*') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-question-circle"></i>
                          <p>
                              FAQ
                          </p>
                      </a>
                  </li>

                  <li class="nav-header">Account</li>
                  <li class="nav-item">
                      <form method="POST" action="{{ route('logout') }}" id="logout-form" class="d-none">
                          @csrf
                      </form>
                      <a href="#" onclick="event.preventDefault(); confirmLogout();"
                          class="nav-link {{ request()->routeIs('logout') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-sign-out-alt"></i>
                          <p>Logout</p>
                      </a>
                  </li>
              </ul>
          </nav>
          <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
  </aside>
  </aside>
