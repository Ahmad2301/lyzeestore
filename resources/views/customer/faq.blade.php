@extends('layouts.customer')

@section('title', 'FAQ - Pertanyaan yang Sering Diajukan')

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

    .faq-section {
        padding: 80px 0;
        background: rgba(15, 15, 26, 0.95);
    }
    .faq-card {
        background: linear-gradient(145deg, rgba(26, 26, 46, 0.9), rgba(15, 15, 26, 0.9));
        border: 1px solid rgba(0, 255, 255, 0.3);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 20px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
    }
    .faq-card::before {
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
    .faq-card:hover::before {
        opacity: 1;
        transform: rotate(45deg) translate(50%, 50%);
    }
    .faq-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 60px rgba(0, 255, 255, 0.3);
        border-color: rgba(0, 255, 255, 0.6);
    }
    .faq-question {
        font-size: 1.4rem;
        font-weight: 700;
        color: #00ffff;
        margin-bottom: 15px;
        text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
    }
    .faq-answer {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.7;
        margin-bottom: 0;
    }
    .faq-number {
        display: inline-block;
        background: linear-gradient(45deg, #00ffff, #ff00ff);
        color: #ffffff;
        font-weight: 700;
        font-size: 1.2rem;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        text-align: center;
        line-height: 40px;
        margin-right: 15px;
        vertical-align: top;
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
        .faq-card { padding: 20px; }
        .contact-card { padding: 30px 20px; }
    }
</style>
@endpush

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">FAQ - Pertanyaan yang Sering Diajukan</h1>
        <p class="hero-subtitle">Panduan cepat untuk semua kebutuhan gaming Anda di LyzeeStore.online.</p>
    </div>
</section>

<section class="faq-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">1</span>Apa itu LyzeeStore.online?
                    </div>
                    <div class="faq-answer">
                        LyzeeStore.online adalah platform e-commerce gaming yang menyediakan layanan top up game, joki game, dan jual akun game. Semua prosesnya praktis, aman, dan otomatis. Kami juga bekerja sama langsung dengan DigiFlazz untuk semua produk top up.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">2</span>Gimana cara top up di LyzeeStore?
                    </div>
                    <div class="faq-answer">
                        Langkah-langkahnya simpel banget:<br>
                        • Pilih produk/game yang mau kamu top up.<br>
                        • Klik Beli Sekarang.<br>
                        • Masukkan ID game, nomor HP, dan email kamu.<br>
                        • Pilih metode pembayaran yang kamu mau.<br>
                        • Klik Lanjutkan Pembayaran, lalu Bayar.<br>
                        Setelah pembayaran sukses, produk akan langsung dikirim otomatis ke akun game kamu.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">3</span>Apakah langkahnya sama untuk joki game dan jual akun game?
                    </div>
                    <div class="faq-answer">
                        Ya, prosesnya mirip banget:<br>
                        • Pilih produk atau paket joki / akun game yang kamu mau.<br>
                        • Klik Beli Sekarang.<br>
                        • Isi data yang diminta (ID game, kontak, email).<br>
                        • Pilih metode pembayaran, lalu lanjutkan transaksi.<br>
                        Begitu pembayaran selesai, pesanan kamu akan langsung diproses sesuai ketentuan.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">4</span>Apa itu layanan joki gendong?
                    </div>
                    <div class="faq-answer">
                        Di LyzeeStore, joki gendong berarti kamu mabar langsung sama tim kami — bukan kasih akun kamu buat dimainin orang lain. Jadi, kamu tetap login di akun sendiri, dan tim kami bakal bantu "gendong" kamu naik rank sesuai pesanan. Aman, legal, dan seru.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">5</span>Apakah transaksi di LyzeeStore aman?
                    </div>
                    <div class="faq-answer">
                        Aman 100%. Kami pakai sistem otomatis dan gateway pembayaran resmi yang terenkripsi. Produk top up juga dikirim langsung lewat sistem DigiFlazz, jadi gak ada manipulasi manual.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">6</span>Berapa lama proses top up atau joki?
                    </div>
                    <div class="faq-answer">
                        Biasanya cuma butuh 1–5 menit setelah pembayaran berhasil. Untuk joki, waktu pengerjaan menyesuaikan paket atau rank yang kamu pesan. Estimasi selalu ditampilkan di detail produk.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">7</span>Bagaimana sistem pengiriman akun game yang dibeli?
                    </div>
                    <div class="faq-answer">
                        Setelah kamu checkout dan pembayaran sukses, detail akun (username & password) dikirim otomatis ke email kamu. Cek folder Inbox dan Spam ya — kadang sistem email suka ngumpetin pesan otomatis.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">8</span>Apakah ada garansi untuk akun game?
                    </div>
                    <div class="faq-answer">
                        Ada. Kami kasih garansi 3 hari setelah akun dikirim. Kalau ada masalah seperti login gagal atau data gak sesuai, kamu bisa klaim garansi lewat support@lyzeestore.online. Kalau lewat dari 3 hari, garansi hangus otomatis.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">9</span>Apa yang harus dilakukan kalau top up belum masuk?
                    </div>
                    <div class="faq-answer">
                        Pastikan dulu:<br>
                        • Pembayaran kamu sudah benar-benar sukses.<br>
                        • ID game dan data yang kamu isi sesuai.<br>
                        Kalau udah benar tapi belum masuk, kirim detail transaksi ke support@lyzeestore.online — tim kami bakal bantu cek status pesanan.
                    </div>
                </div>

                <div class="faq-card">
                    <div class="faq-question">
                        <span class="faq-number">10</span>Bisakah saya kerja sama atau jadi reseller?
                    </div>
                    <div class="faq-answer">
                        Bisa banget! Kami terbuka untuk kerja sama dengan reseller, influencer, komunitas gaming, atau brand. Kirim proposal atau ajakan kolaborasi ke partnership@lyzeestore.online.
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

<div class="text-center">
    <a href="{{ route('customer.about') }}" class="back-btn">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Halaman Utama
    </a>
</div>
@endsection
