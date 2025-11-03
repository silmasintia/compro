<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- Fullscreen -->
    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>

    <!-- User Dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">
        Halo, {{ Auth::user()->name }}!
        <i class="fas fa-caret-down ml-1"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right">
        <form action="{{ route('logout') }}" method="POST" id="logout-form">
          @csrf
          <a href="#" class="dropdown-item" onclick="event.preventDefault(); confirmLogout();">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
          </a>
        </form>
      </div>
    </li>
  </ul>
</nav>
<!-- /.navbar -->