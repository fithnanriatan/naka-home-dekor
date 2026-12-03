@props(['services' => collect()])

{{-- ========================================================= --}}
{{-- Contact Section --}}
{{-- ========================================================= --}}
<section id="contact" class="contact-section py-5 position-relative overflow-hidden" style="background-color: #f9fafb;">
    <div class="container py-4">
        
        {{-- Section Header --}}
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="about__label">KONTAK</span>
            <h2 class="display-5 fw-bold text-dark mb-3">Mari Mulai Bersama</h2>
            <p class="text-muted fs-6 mx-auto mb-0" style="max-width: 600px; line-height: 1.6;">
                Konsultasi pertama Anda gratis. Ceritakan ruang impian Anda kepada kami.
            </p>
        </div>

        <div class="row g-4 align-items-start">
            
            {{-- Left Column: Contact Form --}}
            <div class="col-lg-7" data-aos="fade-up">
                <div class="card border-0 rounded-4 p-4 p-md-5 shadow-sm bg-white">
                    <form id="contactForm" onsubmit="event.preventDefault(); sendContactForm('whatsapp');">
                        <div class="row g-3">
                            
                            {{-- Nama Lengkap --}}
                            <div class="col-md-6">
                                <label for="contact_name" class="form-label text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">NAMA LENGKAP *</label>
                                <input type="text" id="contact_name" class="form-control bg-light border-0 py-3 px-3 rounded-3 text-dark shadow-none" placeholder="John Doe" required>
                            </div>

                            {{-- Nomor Telepon --}}
                            <div class="col-md-6">
                                <label for="contact_phone" class="form-label text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">NOMOR TELEPON *</label>
                                <input type="tel" id="contact_phone" class="form-control bg-light border-0 py-3 px-3 rounded-3 text-dark shadow-none" placeholder="+62 812-xxxx-xxxx" required>
                            </div>

                            {{-- Email --}}
                            <div class="col-12">
                                <label for="contact_email" class="form-label text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">EMAIL</label>
                                <input type="email" id="contact_email" class="form-control bg-light border-0 py-3 px-3 rounded-3 text-dark shadow-none" placeholder="email@anda.com">
                            </div>

                            {{-- Alamat Properti --}}
                            <div class="col-12">
                                <label for="contact_address" class="form-label text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">ALAMAT PROPERTI</label>
                                <input type="text" id="contact_address" class="form-control bg-light border-0 py-3 px-3 rounded-3 text-dark shadow-none" placeholder="Jl. Contoh No. 1, Jakarta">
                            </div>

                            {{-- Layanan yang Diinginkan --}}
                            <div class="col-md-6">
                                <label for="contact_service" class="form-label text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">LAYANAN YANG DIINGINKAN</label>
                                <select id="contact_service" class="form-select bg-light border-0 py-3 px-3 rounded-3 text-dark shadow-none">
                                    <option value="" selected disabled>Pilih layanan...</option>
                                    @if(isset($services) && count($services) > 0)
                                        @foreach($services as $svc)
                                            <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                                        @endforeach
                                    @else
                                        <option value="Kitchen Set Custom">Kitchen Set Custom</option>
                                        <option value="Interior Kamar Tidur">Interior Kamar Tidur</option>
                                        <option value="Living Room Design">Living Room Design</option>
                                        <option value="Custom Furniture">Custom Furniture</option>
                                    @endif
                                    <option value="Custom / Lainnya">Custom / Lainnya</option>
                                </select>
                            </div>

                            {{-- Estimasi Budget --}}
                            <div class="col-md-6">
                                <label for="contact_budget" class="form-label text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">ESTIMASI BUDGET</label>
                                <input type="number" id="contact_budget" min="0" step="500000" class="form-control bg-light border-0 py-3 px-3 rounded-3 text-dark shadow-none" placeholder="Contoh: 75000000">
                                <small class="text-muted">Masukkan nominal dalam Rupiah.</small>
                            </div>

                            {{-- Ceritakan Ruang Impian Anda --}}
                            <div class="col-12">
                                <label for="contact_message" class="form-label text-uppercase fw-bold text-muted small mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">CERITAKAN RUANG IMPIAN ANDA</label>
                                <textarea id="contact_message" rows="4" class="form-control bg-light border-0 py-3 px-3 rounded-3 text-dark shadow-none" placeholder="Deskripsikan keinginan, gaya, dan kebutuhan Anda..."></textarea>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="col-12 mt-4 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-3">
                                <button type="button" onclick="sendContactForm('whatsapp')" class="btn rounded-pill px-4 py-3 fw-semibold text-white d-inline-flex align-items-center justify-content-center gap-2 shadow-sm" style="background-color: #25d366; border: none;">
                                    <i class="bi bi-whatsapp fs-5"></i>
                                    <span>Kirim via WhatsApp</span>
                                </button>

                                <button type="button" onclick="sendContactForm('email')" class="btn rounded-pill px-4 py-3 fw-semibold text-white d-inline-flex align-items-center justify-content-center gap-2 shadow-sm" style="background-color: #2d5a4c; border: none;">
                                    <span>Kirim via Email</span>
                                    <i class="bi bi-envelope-fill" style="font-size: 0.9rem;"></i>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            {{-- Right Column: Information Cards --}}
            <div class="col-lg-5" data-aos="fade-up">
                
                {{-- 1. Maps Card --}}
                <div class="card border-0 rounded-4 overflow-hidden shadow-sm position-relative mb-4" style="height: 200px;">
                    <a href="https://maps.google.com/?q=Jakarta+Selatan" target="_blank" class="btn btn-sm btn-white bg-white shadow-sm rounded-pill px-3 py-1 position-absolute top-0 start-0 m-3 z-3 text-secondary border border-light-subtle fw-medium small d-inline-flex align-items-center gap-1">
                        Open in Maps <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.75rem;"></i>
                    </a>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.24098251263!2d106.78915645000001!3d-6.2297465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e71740d7a5%3A0x6a93eb30870ed299!2sSouth%20Jakarta%2C%20South%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                {{-- 2. Informasi Kontak Card --}}
                <div class="card border-0 rounded-4 p-4 shadow-sm mb-4 bg-white">
                    <h5 class="fw-bold text-dark mb-4" style="font-size: 1.15rem;">Informasi Kontak</h5>
                    
                    <div class="d-flex flex-column gap-3">
                        {{-- Alamat --}}
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #f0f7f4; color: #2d5a4c;">
                                <i class="bi bi-geo-alt fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">ALAMAT</span>
                                <span class="fw-medium text-dark small">Jl. Raya Interion No. 88, Jakarta Selatan, 12310</span>
                            </div>
                        </div>

                        {{-- Telepon --}}
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #f0f7f4; color: #2d5a4c;">
                                <i class="bi bi-telephone fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">TELEPON</span>
                                <span class="fw-medium text-dark small">+62 812-3456-7890</span>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #f0f7f4; color: #2d5a4c;">
                                <i class="bi bi-envelope fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">EMAIL</span>
                                <span class="fw-medium text-dark small">hello@nakahomedekor.com</span>
                            </div>
                        </div>

                        {{-- Jam Kerja --}}
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: #f0f7f4; color: #2d5a4c;">
                                <i class="bi bi-clock fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">JAM KERJA</span>
                                <span class="fw-medium text-dark small">Senin–Sabtu, 09.00–18.00 WIB</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Ikuti Kami Card --}}
                <div class="card border-0 rounded-4 p-4 text-white shadow-sm" style="background-color: #17181c;">
                    <h5 class="fw-bold text-white mb-3" style="font-size: 1.1rem;">Ikuti Kami</h5>
                    <div class="row g-2">
                        <div class="col-4">
                            <a href="https://instagram.com" target="_blank" class="d-block text-decoration-none p-2 rounded-3 text-center" style="background-color: #23252a;">
                                <span class="d-block fw-semibold mb-1" style="color: #c59d5f; font-size: 0.75rem;">Instagram</span>
                                <span class="d-block contact-social-handle" style="font-size: 0.65rem;">@nakahomedekor</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://tiktok.com" target="_blank" class="d-block text-decoration-none p-2 rounded-3 text-center" style="background-color: #23252a;">
                                <span class="d-block fw-semibold mb-1" style="color: #c59d5f; font-size: 0.75rem;">TikTok</span>
                                <span class="d-block contact-social-handle" style="font-size: 0.65rem;">@nakahomedekor</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://pinterest.com" target="_blank" class="d-block text-decoration-none p-2 rounded-3 text-center" style="background-color: #23252a;">
                                <span class="d-block fw-semibold mb-1" style="color: #c59d5f; font-size: 0.75rem;">Pinterest</span>
                                <span class="d-block contact-social-handle" style="font-size: 0.65rem;">NAKA Home</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
    function sendContactForm(type) {
        const nameInput = document.getElementById('contact_name');
        const phoneInput = document.getElementById('contact_phone');
        const emailInput = document.getElementById('contact_email');
        const addressInput = document.getElementById('contact_address');
        const serviceInput = document.getElementById('contact_service');
        const budgetInput = document.getElementById('contact_budget');
        const messageInput = document.getElementById('contact_message');

        const name = nameInput ? nameInput.value.trim() : '';
        const phone = phoneInput ? phoneInput.value.trim() : '';
        const email = emailInput ? emailInput.value.trim() : '';
        const address = addressInput ? addressInput.value.trim() : '';
        const service = serviceInput ? serviceInput.value : '';
        const budget = budgetInput ? budgetInput.value : '';
        const message = messageInput ? messageInput.value.trim() : '';

        if (!name || !phone) {
            alert('Mohon lengkapi Nama Lengkap dan Nomor Telepon terlebih dahulu.');
            if (!name && nameInput) nameInput.focus();
            else if (phoneInput) phoneInput.focus();
            return;
        }

        let text = `Halo NAKA Home Dekor,\n\nSaya ingin konsultasi mengenai interior / furnitur:\n`;
        text += `• *Nama*: ${name}\n`;
        text += `• *Nomor Telepon*: ${phone}\n`;
        if (email) text += `• *Email*: ${email}\n`;
        if (address) text += `• *Alamat Properti*: ${address}\n`;
        if (service) text += `• *Layanan yang Diinginkan*: ${service}\n`;
        if (budget) text += `• *Estimasi Budget*: ${budget}\n`;
        if (message) text += `• *Detail Keinginan*: ${message}\n`;

        if (type === 'email') {
            const subject = encodeURIComponent(`Konsultasi Interior - ${name}${service ? ' (' + service + ')' : ''}`);
            const plainBody = text.replace(/\*/g, '');
            window.location.href = `mailto:hello@nakahomedekor.com?subject=${subject}&body=${encodeURIComponent(plainBody)}`;
            return;
        }

        const encodedText = encodeURIComponent(text);
        const waNumber = '6281234567890';
        window.open(`https://wa.me/${waNumber}?text=${encodedText}`, '_blank');
    }
</script>
@endpush
