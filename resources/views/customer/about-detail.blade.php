@extends('layouts.customer')

@section('title', 'Tentang Kami - Detail')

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

    .content-section {
        padding: 80px 0;
        background: rgba(15, 15, 26, 0.95);
    }
    .content-card {
        background: linear-gradient(145deg, rgba(26, 26, 46, 0.9), rgba(15, 15, 26, 0.9));
        border: 1px solid rgba(0, 255, 255, 0.3);
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        margin-bottom: 40px;
    }
    .content-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #00ffff;
        margin-bottom: 30px;
        text-align: center;
        text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
    }
    .content-text {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.8;
        margin-bottom: 30px;
    }
    .highlight {
        color: #00ffff;
        font-weight: 600;
        text-shadow: 0 0 5px rgba(0, 255, 255, 0.3);
    }
    .service-section {
        margin-top: 50px;
    }
    .service-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #ff00ff;
        margin-bottom: 20px;
        text-shadow: 0 0 10px rgba(255, 0, 255, 0.5);
    }
    .service-text {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .contact-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #16213e 0%, #0f0f1a 100%);
        text-align: center;
    }
    .contact-card {
        background: rgba(26, 26, 46, 0.95);
        border: 2px solid rgba(0, 255, 255, 0.4);
        border-radius: 25px;
        padding: 50px 40px;
        max-width: 800px;
        margin: 0 auto;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    .contact-title {
        font-size: 2rem;
        font-weight: 700;
        color: #00ffff;
        margin-bottom: 30px;
        text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
    }
    .contact-item {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.9);
    }
    .contact-icon {
        font-size: 1.5rem;
        color: #ff00ff;
        margin-right: 15px;
        width: 30px;
        text-align: center;
    }
    .contact-email {
        color: #00ffff;
        font-weight: 500;
    }

    .back-btn {
        display: inline-block;
        background: linear-gradient(45deg, #00ffff, #ff00ff);
        color: #ffffff;
        padding: 12px 30px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 30px;
    }
    .back-btn:hover {
        background: linear-gradient(45deg, #00cccc, #cc00cc);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 255, 255, 0.4);
        color: #ffffff;
    }

    @media (max-width: 768px) {
        .hero-title { font-size: 2.5rem; }
        .content-card { padding: 30px 20px; }
        .content-title { font-size: 2rem; }
        .contact-card { padding: 30px 20px; }
    }
</style>
@endpush

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">Tentang Kami – LyzeeStore.online</h1>
        <p class="hero-subtitle">Platform terdepan untuk solusi digital gaming yang praktis, cepat, dan aman.</p>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="content-card">
            <p class="content-text">
                Selamat datang di <span class="highlight">LyzeeStore.online</span>, tempatnya top up game, joki, dan jual beli akun game yang praktis, cepat, dan aman. Kami hadir buat kamu para gamers yang pengen semuanya serba simple tanpa ribet.
            </p>

            <div class="service-section">
                <h3 class="service-title">Top Up Game</h3>
                <p class="service-text">
                    Kami bekerja sama langsung dengan <span class="highlight">DigiFlazz</span> sebagai penyedia produk top up game terpercaya — jadi gak perlu khawatir soal kecepatan atau keamanan transaksi. Semua proses top up dilakukan otomatis lewat sistem kami, jadi begitu pembayaran berhasil, produk langsung dikirim.
                </p>
            </div>

            <div class="service-section">
                <h3 class="service-title">Joki Game</h3>
                <p class="service-text">
                    Untuk layanan joki game, konsep kami beda dari yang lain. Di sini, gak ada yang namanya "kamu tinggal tidur, rank naik sendiri." Kami pakai sistem <span class="highlight">joki gendong</span> — kamu mabar bareng tim profesional kami, dan mereka bakal bantu kamu naik rank sesuai pesanan. Seru, aman, dan pastinya fair play.
                </p>
            </div>

            <div class="service-section">
                <h3 class="service-title">Penjualan Akun Game</h3>
                <p class="service-text">
                    Sedangkan untuk penjualan akun game, kami jaga transparansi penuh lewat sistem otomatis. Setelah kamu checkout dan menyelesaikan pembayaran, akun akan dikirim langsung ke email kamu. Kami juga kasih <span class="highlight">garansi 3 hari</span> untuk setiap pembelian. Lewat dari itu, garansi hangus — jadi pastikan kamu segera cek setelah menerima akun.
                </p>
            </div>

            <p class="content-text">
                Kami berkomitmen buat terus ningkatin kualitas layanan, menjaga kepercayaan pengguna, dan bikin pengalaman belanja digital kamu makin gampang dan menyenangkan.
            </p>
        </div>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-card">
            <h2 class="contact-title">Hubungi Kami</h2>
            <p class="content-text" style="margin-bottom: 30px;">Kalau ada pertanyaan, kerja sama, atau butuh bantuan, kamu bisa hubungi kami lewat:</p>

            <div class="contact-item">
                <i class="fas fa-envelope contact-icon"></i>
                <span><span class="contact-email">admin@lyzeestore.online</span> – untuk urusan umum dan administrasi</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-handshake contact-icon"></i>
                <span><span class="contact-email">partnership@lyzeestore.online</span> – untuk kerja sama dan kolaborasi</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-headset contact-icon"></i>
                <span><span class="contact-email">support@lyzeestore.online</span> – untuk bantuan teknis dan kendala transaksi</span>
            </div>

            <p class="content-text" style="margin-top: 30px; font-style: italic;">
                Selamat bertransaksi di LyzeeStore.online — tempat di mana gamers sejati top up, mabar, dan leveling bareng tim terbaik.
            </p>
        </div>
    </div>
</section>

<div class="text-center">
    <a href="{{ route('customer.about') }}" class="back-btn">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Halaman Utama
    </a>
</div>
@endsection
