@if (session('new_customer_credentials'))
    @php
        $cred = session('new_customer_credentials');
        $isReset = ($cred['context'] ?? 'created') === 'reset';
    @endphp
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <strong>
            <i class="bi bi-{{ $isReset ? 'key' : 'person-plus' }} me-1"></i>
            @if ($isReset)
                Password direset untuk {{ $cred['name'] }}
            @else
                Akun customer baru dibuat untuk {{ $cred['name'] }}
            @endif
        </strong>
        <div class="mt-2 credential-box">
            <div><span class="text-muted">Username:</span> <code>{{ $cred['username'] }}</code></div>
            <div><span class="text-muted">Password:</span> <code>{{ $cred['password'] }}</code></div>
        </div>
        <a
            class="btn btn-success btn-sm mt-2"
            target="_blank"
            href="https://wa.me/{{ preg_replace('/\D/', '', $cred['phone']) }}?text={{ urlencode($isReset
                ? "Halo {$cred['name']}, password akun Anda di NAKA HOME DEKOR telah direset:\nUsername: {$cred['username']}\nPassword baru: {$cred['password']}"
                : "Halo {$cred['name']}, berikut akun untuk memantau proyek Anda di NAKA HOME DEKOR:\nUsername: {$cred['username']}\nPassword: {$cred['password']}") }}"
        >
            <i class="bi bi-whatsapp me-1"></i> Kirim {{ $isReset ? 'password baru' : 'kredensial' }} via WhatsApp
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif