<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <!-- Tombol toggle sidebar -->
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Fullscreen button -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Fullscreen">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

<!-- tombol logout (admin layout) -->
<li class="nav-item">
  <a class="nav-link text-danger" href="#"
     onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
     title="Logout">
    <i class="fas fa-sign-out-alt"></i>
  </a>

  <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
    @csrf
  </form>
</li>
    </ul>
</nav>
<!-- /.navbar -->
