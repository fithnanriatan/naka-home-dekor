@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('new_customer_credentials'))
    @php
        $cred = session('new_customer_credentials');
        $isReset = ($cred['context'] ?? 'created') === 'reset';
        $loginUrl = route('login');
        $waMessage = $isReset
            ? "Halo {$cred['name']}, password akun Anda di NAKA HOME DEKOR telah direset.\n\nSilakan masuk di: {$loginUrl}\nUsername: {$cred['username']}\nPassword baru: {$cred['password']}"
            : "Halo {$cred['name']}, berikut akun untuk memantau progres proyek Anda di NAKA HOME DEKOR:\n\nLink Masuk: {$loginUrl}\nUsername: {$cred['username']}\nPassword: {$cred['password']}";
        $waDigits = preg_replace('/\D/', '', $cred['phone'] ?? '');
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
    @endphp

    <div class="modal fade" id="credentialModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="credentialModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fs-6 fw-semibold" id="credentialModalLabel">
                        <i class="bi bi-{{ $isReset ? 'key' : 'person-check' }} me-2"></i>
                        {{ $isReset ? 'Password Baru Siap Dikirim' : 'Akun Pelanggan Berhasil Dibuat' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Segera kirimkan detail akses berikut ke <strong>{{ $cred['name'] }}</strong>. Password ini hanya ditampilkan satu kali demi keamanan.
                    </p>

                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Link Masuk</span>
                            <span class="small fw-medium text-truncate ms-2" style="max-width: 240px;">{{ $loginUrl }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Username</span>
                            <code class="fs-6 fw-semibold text-dark">{{ $cred['username'] }}</code>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted">Password</span>
                            <code class="fs-6 fw-semibold text-primary">{{ $cred['password'] }}</code>
                        </div>
                    </div>

                    <textarea id="credentialMessageText" class="d-none">{{ $waMessage }}</textarea>

                    <div class="d-grid gap-2">
                        @if ($waDigits)
                            <a
                                class="btn btn-success"
                                target="_blank"
                                href="https://wa.me/{{ $waDigits }}?text={{ urlencode($waMessage) }}"
                            >
                                <i class="bi bi-whatsapp me-1"></i> Kirim via WhatsApp Sekarang
                            </a>
                        @endif
                        <button type="button" class="btn btn-outline-primary" id="copyCredentialBtn">
                            <i class="bi bi-clipboard me-1"></i> Salin Pesan Lengkap
                        </button>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Selesai & Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('credentialModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalEl).show();
            }
            const copyBtn = document.getElementById('copyCredentialBtn');
            const msgEl = document.getElementById('credentialMessageText');
            if (copyBtn && msgEl) {
                copyBtn.addEventListener('click', async function () {
                    try {
                        await navigator.clipboard.writeText(msgEl.value);
                        copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i> Pesan Tersalin!';
                        copyBtn.classList.replace('btn-outline-primary', 'btn-outline-success');
                    } catch (e) {
                        msgEl.classList.remove('d-none');
                        msgEl.select();
                        document.execCommand('copy');
                        msgEl.classList.add('d-none');
                    }
                });
            }
        });
    </script>
@endif
