 <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LyzeeStore') }} - @yield('title', 'Home')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Dark Gaming Styles -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: rgba(15, 15, 26, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 255, 255, 0.3);
        }
        .navbar-brand {
            font-family: 'Orbitron', monospace;
            font-weight: 700;
            color: #00ffff !important;
        }
        .navbar-brand:hover { color: #ff00ff !important; }
        .nav-link { font-weight: 500; color: rgba(255,255,255,0.8) !important; position: relative; }
        .nav-link:hover { color: #00ffff !important; }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0; height: 2px;
            bottom: -5px; left: 50%;
            background: linear-gradient(45deg, #00ffff, #ff00ff);
            transform: translateX(-50%);
            transition: all 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }
        .btn-primary {
            background: linear-gradient(45deg, #00ffff, #ff00ff);
            border: 1px solid rgba(0,255,255,0.3);
            font-weight: 600;
            color: #ffffff !important;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #00cccc, #cc00cc);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,255,255,0.4);
        }
        .card {
            background: rgba(26,26,46,0.9);
            border: 1px solid rgba(0,255,255,0.3);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,255,255,0.2);
            border-color: rgba(0,255,255,0.5);
        }
        .card-header { background: rgba(15,15,26,0.8); border-bottom: 1px solid rgba(0,255,255,0.3); color: #00ffff; }
        .form-control {
            background: rgba(26,26,46,0.8);
            border: 1px solid rgba(0,255,255,0.3);
            color: #fff; border-radius: 8px;
        }
        .form-control:focus { background: rgba(26,26,46,0.9); border-color: #00ffff; box-shadow: 0 0 10px rgba(0,255,255,0.3); }
        .form-label { color: #00ffff; font-weight: 500; }
        footer { background: rgba(15,15,26,0.9); border-top: 1px solid rgba(0,255,255,0.3); color: rgba(255,255,255,0.7); }
        @media (max-width:768px){ .navbar-brand{font-size:1.2rem;} .card{margin:1rem 0;} }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="https://lyzeestore.online/home"><img src="{{ asset('storage/products/logo.png') }}" alt="LyzeeStore" style="height: 40px; width: auto;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="https://lyzeestore.online/home"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://lyzeestore.online/top-up"><i class="fas fa-mobile-alt me-1"></i>Top Up</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://lyzeestore.online/joki"><i class="fas fa-gamepad me-1"></i>Joki Game</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://lyzeestore.online/akun"><i class="fas fa-user-circle me-1"></i>Akun Game</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://lyzeestore.online/tentang-kami"><i class="fa fa-info-circle"></i> Tentang Kami</a></li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="background: rgba(26,26,46,0.9); border: 1px solid rgba(0,255,255,0.3);">
                                <li><a class="dropdown-item text-white-50" href="https://lyzeestore.online/customer/history"><i class="fas fa-history me-2"></i>History Pesanan</a></li>
                                <li><a class="dropdown-item text-white-50" href="https://lyzeestore.online/customer/profile"><i class="fas fa-user-edit me-2"></i>My Profil</a></li>
                                <li><hr class="dropdown-divider" style="border-color: rgba(0,255,255,0.3);"></li>
                                <li>
                                    <form id="logout-form" action="{{ route('customer.logout') }}" method="POST" class="d-none">@csrf</form>
                                    <a class="dropdown-item text-white-50" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="https://lyzeestore.online/login"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="https://lyzeestore.online/register"><i class="fas fa-user-plus me-1"></i>Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main -->
    <main class="flex-grow-1" style="padding-top: 80px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-5 py-5 position-relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="footer-bg-pattern position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at 20% 80%, rgba(0,255,255,0.1) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(255,0,255,0.1) 0%, transparent 50%), linear-gradient(135deg, rgba(15,15,26,0.95) 0%, rgba(26,26,46,0.98) 100%); z-index: -1;"></div>

        <div class="container position-relative">
            <!-- Newsletter Section -->
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h5 class="text-white mb-3 fw-bold">Stay Connected with LyzeeStore</h5>
                    <p class="text-white mb-4"><span style="background: linear-gradient(45deg, #00ffff, #ff00ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Dapatkan update terbaru tentang promo dan produk gaming terbaru</p></span>
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="email" class="form-control bg-dark border-secondary text-white" placeholder="Masukkan email Anda" style="border-radius: 25px 0 0 25px;">
                                <button class="btn btn-primary px-4" type="button" style="border-radius: 0 25px 25px 0; background: linear-gradient(45deg, #00ffff, #ff00ff); border: none;">Subscribe</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Brand Section -->
                <div class="col-lg-4 col-md-6">
                    <div class="mb-3 d-flex align-items-center">
                        <img src="{{ asset('storage/products/logo.png') }}" alt="LyzeeStore" style="height: 50px; width: auto; filter: brightness(0) invert(1);" class="me-3">
                        <div>
                            <h5 class="text-white mb-0 fw-bold"><span style="background: linear-gradient(45deg, #00ffff, #ff00ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">LyzeeStore</h5></span>
                        <div style="height: 2px; width: 30px; background: linear-gradient(45deg, #00ffff, #ff00ff); margin-top: 5px;"></div>
                            <small class="text-white">Gaming Store Terpercaya</small>
                        </div>
                    </div>
                    <p class="text-white mb-4">Top Up Cepat & Aman untuk semua kebutuhan gaming Anda. Dari diamond hingga voucher, proses instan dengan harga kompetitif.</p>
                    <div class="social-links d-flex gap-3">
                        <a href="#" class="social-icon p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(0,255,255,0.1); color: #00ffff; transition: all 0.3s ease; border: 1px solid rgba(0,255,255,0.3);" title="Discord" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 0 15px rgba(0,255,255,0.5)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';"><i class="fab fa-discord"></i></a>
                        <a href="https://www.instagram.com/lyzeestore855?igsh=eDF1OGw1ZW4ybjBv" class="social-icon p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(0,255,255,0.1); color: #00ffff; transition: all 0.3s ease; border: 1px solid rgba(0,255,255,0.3);" title="Instagram" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 0 15px rgba(0,255,255,0.5)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/6285929961513" class="social-icon p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(0,255,255,0.1); color: #00ffff; transition: all 0.3s ease; border: 1px solid rgba(0,255,255,0.3);" title="WhatsApp" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 0 15px rgba(0,255,255,0.5)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://t.me/lyzeestoreBot" class="social-icon p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(0,255,255,0.1); color: #00ffff; transition: all 0.3s ease; border: 1px solid rgba(0,255,255,0.3);" title="Telegram" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 0 15px rgba(0,255,255,0.5)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-4 position-relative">
                        <span style="background: linear-gradient(45deg, #00ffff, #ff00ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Layanan</span>
                        <div style="height: 2px; width: 30px; background: linear-gradient(45deg, #00ffff, #ff00ff); margin-top: 5px;"></div>
                    </h6>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="https://lyzeestore.online/top-up" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>Top Up</a></li>
                        <li class="mb-3"><a href="https://lyzeestore.online/joki" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>Joki Game</a></li>
                        <li class="mb-3"><a href="https://lyzeestore.online/akun" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>Akun Game</a></li>
                        <li class="mb-3"><a href="https://lyzeestore.online/home" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>Produk</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-4 position-relative">
                        <span style="background: linear-gradient(45deg, #00ffff, #ff00ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Dukungan</span>
                        <div style="height: 2px; width: 30px; background: linear-gradient(45deg, #00ffff, #ff00ff); margin-top: 5px;"></div>
                    </h6>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="https://lyzeestore.online/tentang-kami" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>Tentang Kami</a></li>
                        <li class="mb-3"><a href="https://lyzeestore.online/faq" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>FAQ</a></li>
                        <li class="mb-3"><a href="#" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>Kontak</a></li>
                        <li class="mb-3"><a href="#" class="text-white text-decoration-none d-flex align-items-center transition-all" style="transition: all 0.3s ease;" onmouseover="this.style.color='#00ffff'; this.style.transform='translateX(5px)';" onmouseout="this.style.color=''; this.style.transform='translateX(0)';"><i class="fas fa-chevron-right me-2" style="font-size: 0.8rem;"></i>Bantuan</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="text-white fw-bold mb-4 position-relative">
                        <span style="background: linear-gradient(45deg, #00ffff, #ff00ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Hubungi Kami</span>
                        <div style="height: 2px; width: 30px; background: linear-gradient(45deg, #00ffff, #ff00ff); margin-top: 5px;"></div>
                    </h6>
                    <div class="contact-item d-flex align-items-center mb-3 p-2 rounded" style="background: rgba(0,255,255,0.05); border: 1px solid rgba(0,255,255,0.2); transition: all 0.3s ease;" onmouseover="this.style.background='rgba(0,255,255,0.1)'; this.style.borderColor='rgba(0,255,255,0.5)';" onmouseout="this.style.background='rgba(0,255,255,0.05)'; this.style.borderColor='rgba(0,255,255,0.2)';">
                        <div class="icon-wrapper me-3 p-2 rounded-circle" style="background: rgba(0,255,255,0.2); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-envelope" style="color: #00ffff;"></i>
                        </div>
                        <div class="text-start">
                            <small class="text-white d-block">Email Support</small>
                            <a href="mailto:support@lyzeestore.online" class="text-white text-decoration-none">support@lyzeestore.online</a>
                        </div>
                    </div>
                    <div class="contact-item d-flex align-items-center mb-3 p-2 rounded" style="background: rgba(0,255,255,0.05); border: 1px solid rgba(0,255,255,0.2); transition: all 0.3s ease;" onmouseover="this.style.background='rgba(0,255,255,0.1)'; this.style.borderColor='rgba(0,255,255,0.5)';" onmouseout="this.style.background='rgba(0,255,255,0.05)'; this.style.borderColor='rgba(0,255,255,0.2)';">
                        <div class="icon-wrapper me-3 p-2 rounded-circle" style="background: rgba(0,255,255,0.2); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fab fa-whatsapp" style="color: #00ffff;"></i>
                        </div>
                        <div class="text-start">
                            <small class="text-white d-block">WhatsApp</small>
                            <a href="https://wa.me/6285929961513" class="text-white text-decoration-none">+62 859-2996-1513</a>
                        </div>
                    </div>
                    <div class="contact-item d-flex align-items-center mb-4 p-2 rounded" style="background: rgba(0,255,255,0.05); border: 1px solid rgba(0,255,255,0.2); transition: all 0.3s ease;" onmouseover="this.style.background='rgba(0,255,255,0.1)'; this.style.borderColor='rgba(0,255,255,0.5)';" onmouseout="this.style.background='rgba(0,255,255,0.05)'; this.style.borderColor='rgba(0,255,255,0.2)';">
                        <div class="icon-wrapper me-3 p-2 rounded-circle" style="background: rgba(0,255,255,0.2); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock" style="color: #00ffff;"></i>
                        </div>
                        <div class="text-start">
                            <small class="text-white d-block">Customer Support</small>
                            <a href="https://cdn.botpress.cloud/webchat/v3.3/shareable.html?configUrl=https://files.bpcontent.cloud/2025/09/12/19/20250912195505-9UZ3U5BF.json" class="text-white text-decoration-none">24/7 Available</a>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-white">Kami siap membantu Anda kapan saja! <i class="fas fa-heart text-danger"></i></small>
                    </div>
                </div>
            </div>

            <hr class="my-5" style="border-color: rgba(0,255,255,0.3); box-shadow: 0 0 10px rgba(0,255,255,0.2);">

            <div class="row align-items-center text-center text-md-start">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="mb-0 text-white">&copy; 2024 LyzeeStore. All rights reserved. Made with <i class="fas fa-heart text-danger pulse"></i> for gamers.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white text-decoration-none me-3" style="transition: color 0.3s ease;" onmouseover="this.style.color='#00ffff';" onmouseout="this.style.color='';">Terms of Service</a>
                    <span class="text-white">|</span>
                    <a href="#" class="text-white text-decoration-none ms-3" style="transition: color 0.3s ease;" onmouseover="this.style.color='#00ffff';" onmouseout="this.style.color='';">Privacy Policy</a>
                </div>
            </div>
        </div>

        <!-- Floating Action Button for Quick Contact -->
        <div class="position-fixed bottom-0 end-0 m-4" style="z-index: 1050;">
            <a href="https://wa.me/6281234567890" class="btn btn-success rounded-circle p-3 shadow-lg" style="width: 60px; height: 60px; background: linear-gradient(45deg, #25d366, #128c7e); border: none; animation: pulse 2s infinite;" title="Chat via WhatsApp">
                <i class="fab fa-whatsapp fa-lg"></i>
            </a>
        </div>
    </footer>

    <style>
        .footer .social-icon:hover {
            background: linear-gradient(45deg, #00ffff, #ff00ff) !important;
            color: white !important;
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .footer-bg-pattern {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(0,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,0,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
        }
        .form-control::placeholder {
         color: #ffffff;          /* warna putih */
         opacity: 1;              /* biar gak transparan */
   }
    </style>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Laravel Blade Script Stack -->
    @stack('scripts')
</body>
</html>
