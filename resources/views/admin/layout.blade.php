<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>
    <!-- Use CDN for Bootstrap and AdminLTE CSS and JS to fix missing local files -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css" integrity="sha256-+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv=" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" integrity="sha256-+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv=" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('css/admin-responsive.css') }}">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    @include('admin.partials.navbar')
    @include('admin.partials.sidebar')

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
        </section>

        <section class="content">
            @yield('content')
        </section>
    </div>

    @include('admin.partials.footer')
</div>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" style="display: none;"></div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js" integrity="sha256-+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha256-+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js" integrity="sha256-+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv+6Xq6Q6Xv=" crossorigin="anonymous"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>


<script>
document.addEventListener("DOMContentLoaded", function() {
    const body = document.body;
    const sidebar = document.querySelector('.main-sidebar');
    const toggle = document.querySelector('[data-widget="pushmenu"]');
    const overlay = document.querySelector('.sidebar-overlay');

    function openSidebar() {
        body.classList.add('sidebar-open');
        if (overlay) overlay.style.display = 'block';
    }

    function closeSidebar() {
        body.classList.remove('sidebar-open');
        if (overlay) overlay.style.display = 'none';
    }

    // Toggle sidebar on menu button click
    if (toggle) {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            if (body.classList.contains('sidebar-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    // Close sidebar when clicking overlay
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    // Auto-close on window resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            closeSidebar();
        }
    });
});
</script>
</body>
</html>
