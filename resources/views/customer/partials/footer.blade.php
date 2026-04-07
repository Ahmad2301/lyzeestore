<!-- Footer -->
<footer class="footer mt-5 py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5 class="text-cyan mb-3">
                    <i class="fas fa-gamepad me-2"></i>LyzeeStore
                </h5>
                <p class="mb-3">Platform terpercaya untuk top up game, joki game, dan jual beli akun game premium.</p>
                <div class="social-links">
                    <a href="#" class="social-link">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link">
                        <i class="fab fa-discord"></i>
                    </a>
                    <a href="#" class="social-link">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="text-cyan mb-3">Layanan</h6>
                <ul class="footer-links">
                    <li><a href="#topup">Top Up Game</a></li>
                    <li><a href="#joki">Joki Game</a></li>
                    <li><a href="#akun">Akun Game</a></li>
                    <li><a href="{{ route('customer.contact') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="text-cyan mb-3">Bantuan</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('customer.faq') }}">FAQ</a></li>
                    <li><a href="{{ route('customer.panduan') }}">Panduan</a></li>
                    <li><a href="{{ route('customer.terms') }}">Syarat & Ketentuan</a></li>
                    <li><a href="{{ route('customer.privacy') }}">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="text-cyan mb-3">Kontak Kami</h6>
                <div class="contact-info">
                    <p><i class="fas fa-envelope me-2"></i>support@lyzeestore.online</p>
                    <p><i class="fas fa-phone me-2"></i>+62 812-3456-7890</p>
                    <p><i class="fas fa-clock me-2"></i>24/7 Support</p>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        &copy; 2024 LyzeeStore. All rights reserved.
                    </small>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Styles */
.footer {
    background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 100%);
    border-top: 1px solid rgba(0, 255, 255, 0.1);
    position: relative;
    overflow: hidden;
}

.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(0, 255, 255, 0.5), transparent);
}

.text-cyan {
    color: #00ffff !important;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 8px;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: color 0.3s ease;
    font-size: 14px;
}

.footer-links a:hover {
    color: #00ffff;
}

.social-links {
    display: flex;
    gap: 12px;
}

.social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: rgba(0, 255, 255, 0.1);
    border: 1px solid rgba(0, 255, 255, 0.3);
    border-radius: 50%;
    color: #00ffff;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: rgba(0, 255, 255, 0.2);
    border-color: #00ffff;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 255, 255, 0.3);
}

.contact-info p {
    margin-bottom: 8px;
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
}

.contact-info i {
    color: #00ffff;
    width: 16px;
}
</style>
