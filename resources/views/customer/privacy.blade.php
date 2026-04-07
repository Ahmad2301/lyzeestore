@extends('layouts.customer')

@section('title', 'Kebijakan Privasi - LyzeeStore.online')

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
    .last-updated {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.6);
        text-align: center;
        margin-bottom: 40px;
        font-style: italic;
    }
    .content-text {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.8;
        margin-bottom: 30px;
    }
    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #ff00ff;
        margin-bottom: 20px;
        text-shadow: 0 0 10px rgba(255, 0, 255, 0.5);
    }
    .highlight {
        color: #00ffff;
        font-weight: 600;
        text-shadow: 0 0 5px rgba(0, 255, 255, 0.3);
    }
    .list-item {
        margin-bottom: 15px;
        padding-left: 20px;
        position: relative;
    }
    .list-item::before {
        content: '•';
        position: absolute;
        left: 0;
        color: #00ffff;
        font-weight: bold;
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
        <h1 class="hero-title">Kebijakan Privasi</h1>
        <p class="hero-subtitle">LyzeeStore.online berkomitmen menjaga privasi dan keamanan data Anda.</p>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="content-card">
            <h2 class="content-title">Kebijakan Privasi – LyzeeStore.online</h2>
            <p class="last-updated">Terakhir diperbarui: Oktober 2025</p>

            <p class="content-text">
                Selamat datang di LyzeeStore.online. Privasi kamu adalah prioritas kami. Dokumen ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi data pribadi pengguna saat menggunakan layanan kami.
            </p>

            <h3 class="section-title">1. Informasi yang Kami Kumpulkan</h3>
            <p class="content-text">
                Kami hanya mengumpulkan data yang dibutuhkan untuk memproses transaksi dan menjaga keamanan layanan, meliputi:
            </p>
            <div class="list-item">Nama lengkap atau username</div>
            <div class="list-item">Alamat email dan nomor telepon</div>
            <div class="list-item">ID akun game dan data transaksi</div>
            <div class="list-item">Metode serta status pembayaran</div>
            <p class="content-text">
                Kami tidak menyimpan informasi sensitif seperti detail kartu debit/kredit atau kata sandi login akun game. Semua transaksi pembayaran diproses melalui gateway pembayaran resmi yang terenkripsi.
            </p>

            <h3 class="section-title">2. Cara Kami Menggunakan Data</h3>
            <p class="content-text">
                Data yang kamu berikan digunakan untuk:
            </p>
            <div class="list-item">Memproses dan mengirim pesanan (top up, joki, atau akun game)</div>
            <div class="list-item">Mengirim notifikasi transaksi melalui email</div>
            <div class="list-item">Memberikan dukungan pelanggan dan memverifikasi garansi</div>
            <div class="list-item">Meningkatkan layanan dan pengalaman pengguna di situs kami</div>
            <div class="list-item">Mengirim informasi promosi (jika kamu setuju menerima)</div>
            <p class="content-text">
                Kami tidak menjual, menyewakan, atau membagikan data pribadi kamu ke pihak ketiga tanpa izin, kecuali jika diwajibkan oleh hukum.
            </p>

            <h3 class="section-title">3. Keamanan Data</h3>
            <p class="content-text">
                Kami menggunakan sistem keamanan berlapis untuk melindungi data pengguna, termasuk:
            </p>
            <div class="list-item">Enkripsi SSL (Secure Socket Layer) pada semua halaman transaksi</div>
            <div class="list-item">Integrasi pembayaran melalui gateway resmi</div>
            <div class="list-item">Sistem database yang terproteksi dari akses tidak sah</div>
            <p class="content-text">
                Namun, meski kami berusaha semaksimal mungkin, tidak ada sistem digital yang sepenuhnya bebas risiko. Pengguna juga diharapkan menjaga kerahasiaan data pribadinya.
            </p>

            <h3 class="section-title">4. Penyimpanan dan Penghapusan Data</h3>
            <p class="content-text">
                Data pengguna akan disimpan selama akun aktif atau selama dibutuhkan untuk keperluan transaksi. Kamu berhak mengajukan permintaan penghapusan data pribadi melalui email resmi kami:
            </p>
            <div class="contact-item" style="justify-content: flex-start; margin-bottom: 20px;">
                <i class="fas fa-envelope contact-icon"></i>
                <span><span class="contact-email">admin@lyzeestore.online</span></span>
            </div>

            <h3 class="section-title">5. Cookie dan Pelacakan</h3>
            <p class="content-text">
                Kami menggunakan cookie untuk meningkatkan pengalaman pengguna, seperti:
            </p>
            <div class="list-item">Mengingat preferensi login dan keranjang belanja</div>
            <div class="list-item">Menganalisis lalu lintas situs untuk perbaikan layanan</div>
            <p class="content-text">
                Kamu bisa menonaktifkan cookie melalui pengaturan browser, namun beberapa fitur mungkin tidak berfungsi optimal.
            </p>

            <h3 class="section-title">6. Layanan Pihak Ketiga</h3>
            <p class="content-text">
                Untuk memproses transaksi, kami bekerja sama dengan beberapa pihak ketiga terpercaya seperti:
            </p>
            <div class="list-item">DigiFlazz untuk penyediaan produk top up</div>
            <div class="list-item">Payment Gateway resmi untuk proses pembayaran</div>
            <p class="content-text">
                Masing-masing pihak memiliki kebijakan privasi sendiri. Kami menyarankan kamu membaca kebijakan mereka juga sebelum bertransaksi.
            </p>

            <h3 class="section-title">7. Hak Pengguna</h3>
            <p class="content-text">
                Kamu berhak untuk:
            </p>
            <div class="list-item">Meminta salinan data pribadi yang tersimpan</div>
            <div class="list-item">Memperbaiki data yang tidak akurat</div>
            <div class="list-item">Meminta penghapusan data pribadi</div>
            <div class="list-item">Menolak penggunaan data untuk tujuan promosi</div>
            <p class="content-text">
                Permintaan dapat diajukan ke:
            </p>
            <div class="contact-item" style="justify-content: flex-start; margin-bottom: 20px;">
                <i class="fas fa-headset contact-icon"></i>
                <span><span class="contact-email">support@lyzeestore.online</span></span>
            </div>

            <h3 class="section-title">8. Perubahan Kebijakan Privasi</h3>
            <p class="content-text">
                Kebijakan ini dapat diperbarui sewaktu-waktu sesuai kebutuhan sistem atau hukum yang berlaku. Setiap perubahan akan diumumkan di halaman ini dengan tanggal pembaruan terbaru.
            </p>

            <p class="content-text" style="text-align: center; font-style: italic; margin-top: 40px;">
                LyzeeStore.online<br>
                Platform e-commerce gaming praktis dan terpercaya untuk top up, joki, dan jual akun game.<br>
                Kami jaga privasi kamu, karena kepercayaan gamer adalah prioritas utama kami.
            </p>
        </div>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-card">
            <h2 class="contact-title">Butuh Bantuan?</h2>
            <p class="content-text" style="margin-bottom: 30px;">Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, hubungi kami.</p>

            <div class="contact-item">
                <i class="fas fa-envelope contact-icon"></i>
                <span><span class="contact-email">admin@lyzeestore.online</span> – untuk urusan umum dan administrasi</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-headset contact-icon"></i>
                <span><span class="contact-email">support@lyzeestore.online</span> – untuk dukungan dan pertanyaan privasi</span>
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
