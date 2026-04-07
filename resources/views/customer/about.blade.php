@extends('layouts.customer')

@section('title', 'Tentang Kami')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);
        padding: 80px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        pointer-events: none;
    }
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: #00ffff;
        text-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }
    .hero-subtitle {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.8);
        max-width: 600px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .features-section {
        padding: 80px 0;
        background: rgba(15, 15, 26, 0.95);
    }
    .feature-card {
        background: linear-gradient(145deg, rgba(26, 26, 46, 0.9), rgba(15, 15, 26, 0.9));
        border: 1px solid rgba(0, 255, 255, 0.3);
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(0, 255, 255, 0.1), transparent);
        transform: rotate(45deg);
        transition: all 0.6s;
        opacity: 0;
    }
    .feature-card:hover::before {
        opacity: 1;
        transform: rotate(45deg) translate(50%, 50%);
    }
    .feature-card:hover {
        transform: translateY(-15px) scale(1.05);
        box-shadow: 0 20px 60px rgba(0, 255, 255, 0.3);
        border-color: rgba(0, 255, 255, 0.6);
    }
    .feature-icon {
        font-size: 4rem;
        color: #00ffff;
        margin-bottom: 20px;
        transition: all 0.3s;
    }
    .feature-card:hover .feature-icon {
        transform: scale(1.2);
        color: #ff00ff;
    }
    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #00ffff;
        margin-bottom: 15px;
    }
    .feature-desc {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        line-height: 1.6;
    }

    .quote-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #16213e 0%, #0f0f1a 100%);
        text-align: center;
    }
    .quote-card {
        background: rgba(26, 26, 46, 0.95);
        border: 2px solid rgba(0, 255, 255, 0.4);
        border-radius: 25px;
        padding: 50px 40px;
        max-width: 800px;
        margin: 0 auto;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        position: relative;
    }
    .quote-card::after {
        content: '"';
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 5rem;
        color: rgba(0, 255, 255, 0.3);
        font-family: serif;
    }
    .quote-title {
        font-size: 2rem;
        font-weight: 700;
        color: #00ffff;
        margin-bottom: 20px;
        text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
    }
    .quote-text {
        font-size: 1.2rem;
        color: #ffffff;
        line-height: 1.8;
        font-style: italic;
    }

    .contact-section {
        padding: 80px 0;
        background: rgba(15, 15, 26, 0.95);
        text-align: center;
    }
    .contact-card {
        background: linear-gradient(145deg, rgba(26, 26, 46, 0.9), rgba(15, 15, 26, 0.9));
        border: 1px solid rgba(0, 255, 255, 0.3);
        border-radius: 20px;
        padding: 50px 40px;
        max-width: 800px;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }
    .contact-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(0, 255, 255, 0.1), transparent);
        transform: rotate(45deg);
        transition: all 0.6s;
        opacity: 0;
    }
    .contact-card:hover::before {
        opacity: 1;
        transform: rotate(45deg) translate(50%, 50%);
    }
    .contact-title {
        font-size: 2rem;
        font-weight: 700;
        color: #00ffff;
        margin-bottom: 20px;
        text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
    }
    .contact-item {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        transition: all 0.3s;
    }
    .contact-item:hover {
        background: rgba(0, 255, 255, 0.1);
        transform: translateY(-5px);
    }
    .contact-icon {
        font-size: 2rem;
        color: #00ffff;
        margin-right: 15px;
        transition: all 0.3s;
    }
    .contact-item:hover .contact-icon {
        color: #ff00ff;
        transform: scale(1.1);
    }
    .contact-email {
        color: #00ffff;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }
    .contact-email:hover {
        color: #ff00ff;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .hero-title { font-size: 2.5rem; }
        .feature-card { margin-bottom: 30px; }
        .quote-card { padding: 30px 20px; }
        .contact-card { padding: 30px 20px; }
        .contact-title { font-size: 1.5rem; }
        .contact-item { flex-direction: column; text-align: center; }
        .contact-icon { margin-right: 0; margin-bottom: 10px; }
    }
</style>
@endpush

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">TENTANG KAMI LYZEE STORE</h1>
        <p class="hero-subtitle">Platform terdepan untuk solusi digital gaming dan top-up yang aman, cepat, dan terpercaya.</p>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="{{ route('customer.about.detail') }}" class="text-decoration-none">
                    <div class="feature-card">
                        <i class="fa-solid fa-circle-info feature-icon"></i>
                        <h3 class="feature-title">Tentang Kami</h3>
                        <p class="feature-desc">Pelajari lebih lanjut tentang misi dan visi LyzeeStore dalam menyediakan layanan digital terbaik.</p>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <a href="{{ route('customer.faq') }}" class="text-decoration-none">
                    <div class="feature-card">
                        <i class="fa-solid fa-message feature-icon"></i>
                        <h3 class="feature-title">Halaman FAQ</h3>
                        <p class="feature-desc">Temukan jawaban atas pertanyaan umum tentang layanan dan proses kami.</p>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <a href="{{ route('customer.privacy') }}" class="text-decoration-none">
                    <div class="feature-card">
                        <i class="fa-solid fa-shield-halved feature-icon"></i>
                        <h3 class="feature-title">Kebijakan Privasi</h3>
                        <p class="feature-desc">Kami berkomitmen menjaga keamanan data dan privasi Anda dengan standar tertinggi.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="quote-section">
    <div class="container">
        <div class="quote-card">
            <h2 class="quote-title">Kutipan LyzeeStore</h2>
            <p class="quote-text">Semua informasi terkait website ini akan ditampilkan di sini. Kami terus berinovasi untuk memberikan pengalaman terbaik bagi para gamer dan pengguna digital.</p>
        </div>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-card">
            <h2 class="contact-title">Butuh Bantuan Lebih Lanjut?</h2>
            <p class="faq-answer" style="margin-bottom: 30px;">Jika pertanyaan Anda tidak terjawab di sini, jangan ragu untuk menghubungi tim kami.</p>

            <div class="contact-item">
                <i class="fas fa-envelope contact-icon"></i>
                <span><span class="contact-email">admin@lyzeestore.online</span> – untuk urusan umum dan administrasi</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-headset contact-icon"></i>
                <span><span class="contact-email">support@lyzeestore.online</span> – untuk bantuan teknis dan kendala transaksi</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-handshake contact-icon"></i>
                <span><span class="contact-email">partnership@lyzeestore.online</span> – untuk kerja sama dan kolaborasi</span>
            </div>
        </div>
    </div>
</section>

@endsection
