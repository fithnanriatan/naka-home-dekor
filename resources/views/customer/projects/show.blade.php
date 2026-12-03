@extends('layouts.customer')

@section('title', $project->name)

@push('styles')
<style>
    .hero-project {
        background: linear-gradient(135deg, var(--brand-900), var(--brand-700));
        color: #fff;
        border: 0;
        border-radius: .9rem;
    }
    .portal-tabs {
        background: #fff;
        border: 1px solid #e5e9f0;
        border-radius: .75rem;
        padding: .35rem;
    }
    .portal-tabs .nav-link {
        color: #4b5563;
        font-weight: 600;
        font-size: .88rem;
        border-radius: .55rem;
        padding: .55rem .75rem;
        text-align: center;
    }
    .portal-tabs .nav-link.active {
        background-color: var(--brand-600);
        color: #fff;
    }
    .timeline-item {
        position: relative;
        padding-left: 1.5rem;
        padding-bottom: 1.5rem;
        border-left: 2px solid #dbe5f0;
    }
    .timeline-item:last-child {
        border-left-color: transparent;
        padding-bottom: 0;
    }
    .timeline-dot {
        position: absolute;
        left: -7px;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--brand-600);
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #bfdbfe;
    }
    .photo-thumb {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        border-radius: .55rem;
        cursor: pointer;
        transition: transform .15s ease;
    }
    .photo-thumb:hover { transform: scale(1.03); }
    .star-btn {
        background: transparent;
        border: 0;
        font-size: 1.85rem;
        color: #d1d5db;
        padding: .1rem .2rem;
        transition: transform .12s ease, color .12s ease;
    }
    .star-btn.active,
    .star-btn:hover { color: #f59e0b; transform: scale(1.1); }
</style>
@endpush

@section('content')
@php
    $totalItems = $project->items->count();
    $doneItems = $project->items->where('status', 'selesai')->count();
    $progressPercent = $totalItems > 0 ? round(($doneItems / $totalItems) * 100) : 0;
    $totalAmount = (float) ($project->total_amount ?? 0);
    $totalPaid = (float) $project->totalPaid();
    $remaining = (float) $project->remainingBalance();
    $paidPercent = $totalAmount > 0 ? min(100, round(($totalPaid / $totalAmount) * 100)) : 0;
    $myReview = $project->reviews->first();
    $waAdminUrl = 'https://wa.me/6281234567890?text=' . urlencode("Halo Admin NAKA HOME DEKOR, saya ingin menanyakan progres proyek \"{$project->name}\".");
@endphp

@if ($hasMultipleProjects)
    <div class="mb-3">
        <a href="{{ route('customer.dashboard', ['list' => 1]) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Semua Proyek Saya
        </a>
    </div>
@endif

{{-- Hero Ringkasan Proyek --}}
<div class="card hero-project mb-3 shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <div class="small opacity-75 mb-1">Pantau Progres Proyek</div>
                <h4 class="fw-bold mb-1">{{ $project->name }}</h4>
                @if ($project->address)
                    <div class="small opacity-75"><i class="bi bi-geo-alt me-1"></i>{{ $project->address }}</div>
                @endif
            </div>
            <x-status-badge :status="$project->status" />
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between small mb-1">
                <span>Pekerjaan Selesai: <strong>{{ $doneItems }} dari {{ $totalItems }} item</strong></span>
                <span class="fw-bold">{{ $progressPercent }}%</span>
            </div>
            <div class="progress bg-white bg-opacity-25" style="height: 10px;">
                <div class="progress-bar bg-warning" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>

        <div class="row g-2 align-items-center pt-2 border-top border-white border-opacity-25">
            <div class="col-6 col-md-4">
                <div class="small opacity-75">Tanggal Mulai</div>
                <div class="fw-semibold small">{{ optional($project->start_date)->format('d M Y') ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-4">
                <div class="small opacity-75">Target Selesai</div>
                <div class="fw-semibold small">{{ optional($project->target_date)->format('d M Y') ?? '-' }}</div>
            </div>
            <div class="col-12 col-md-4 text-md-end mt-2 mt-md-0">
                <a href="{{ $waAdminUrl }}" target="_blank" class="btn btn-light btn-sm text-success fw-semibold w-100 w-md-auto">
                    <i class="bi bi-whatsapp me-1"></i> Tanya Admin via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Banner Ulasan Interaktif (Langsung Tampil di Atas jika Proyek Selesai) --}}
@if ($project->status === 'completed')
    <div class="card border-warning mb-3 shadow-sm">
        <div class="card-body p-3 p-md-4">
            @if ($myReview)
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="badge text-bg-success mb-1"><i class="bi bi-check-circle me-1"></i>Terima kasih atas ulasan Anda</span>
                        <div>
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $myReview->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                            @endfor
                        </div>
                    </div>
                    @if ($myReview->is_approved)
                        <span class="badge text-bg-info">Tampil di Website</span>
                    @endif
                </div>
                <p class="mb-0 text-dark">{{ $myReview->comment }}</p>
            @else
                <h5 class="h6 fw-bold mb-1">Proyek Anda telah selesai! Bagaimana pengalaman Anda?</h5>
                <p class="small text-muted mb-3">Ulasan Anda sangat berarti untuk meningkatkan kualitas layanan NAKA HOME DEKOR.</p>

                <form method="POST" action="{{ route('customer.reviews.store', $project) }}">
                    @csrf
                    <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 5) }}">

                    <div class="mb-3">
                        <div class="d-flex align-items-center gap-1" id="starRatingGroup">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" class="star-btn" data-value="{{ $i }}" aria-label="{{ $i }} bintang">
                                    <i class="bi bi-star-fill"></i>
                                </button>
                            @endfor
                            <span class="ms-2 small fw-semibold text-warning" id="ratingLabel">Sangat Puas</span>
                        </div>
                        @error('rating')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <textarea
                            name="comment"
                            rows="2"
                            class="form-control @error('comment') is-invalid @enderror"
                            placeholder="Ceritakan hasil pengerjaan atau pelayanan tim kami..."
                            required
                        >{{ old('comment') }}</textarea>
                        @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-send me-1"></i> Kirim Ulasan
                    </button>
                </form>
            @endif
        </div>
    </div>
@endif

{{-- Navigasi 3 Tab Mobile-Friendly --}}
<ul class="nav nav-pills nav-fill portal-tabs mb-3" id="projectTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-pekerjaan" data-bs-toggle="pill" data-bs-target="#pane-pekerjaan" type="button" role="tab">
            <i class="bi bi-list-check me-1"></i> Pekerjaan
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-timeline" data-bs-toggle="pill" data-bs-target="#pane-timeline" type="button" role="tab">
            <i class="bi bi-images me-1"></i> Foto & Progres
            @if ($project->versions->count() > 0)
                <span class="badge rounded-pill text-bg-light text-dark ms-1">{{ $project->versions->count() }}</span>
            @endif
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-pembayaran" data-bs-toggle="pill" data-bs-target="#pane-pembayaran" type="button" role="tab">
            <i class="bi bi-wallet2 me-1"></i> Pembayaran
        </button>
    </li>
</ul>

<div class="tab-content">
    {{-- TAB 1: Daftar Pekerjaan Terkini --}}
    <div class="tab-pane fade show active" id="pane-pekerjaan" role="tabpanel">
        @if ($project->description)
            <div class="card mb-3">
                <div class="card-body py-3">
                    <div class="small text-muted fw-semibold mb-1">Catatan Proyek</div>
                    <p class="mb-0 small">{{ $project->description }}</p>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Status Pekerjaan Saat Ini</span>
                <span class="small text-muted">{{ $doneItems }}/{{ $totalItems }} selesai</span>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($project->items as $item)
                    <div class="list-group-item py-3 d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-medium">{{ $item->description }}</div>
                            <div class="small text-muted">
                                {{ rtrim(rtrim($item->quantity, '0'), '.') }} {{ $item->unit }}
                            </div>
                        </div>
                        <x-status-badge :status="$item->status" />
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">Belum ada rincian pekerjaan.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- TAB 2: Timeline Laporan Progres & Galeri Foto --}}
    <div class="tab-pane fade" id="pane-timeline" role="tabpanel">
        <div class="card">
            <div class="card-body p-3 p-md-4">
                @if ($project->versions->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-camera fs-2 d-block mb-2"></i>
                        <p class="mb-0 small">Belum ada laporan progres yang diunggah. Foto dan catatan pengerjaan akan tampil di sini.</p>
                    </div>
                @else
                    <div class="pt-1">
                        @foreach ($project->versions as $version)
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                                    <span class="fw-bold text-dark">Laporan Progres #{{ $version->version_number }}</span>
                                    <span class="small text-muted">{{ $version->created_at->format('d M Y, H:i') }}</span>
                                </div>

                                @if ($version->notes)
                                    <p class="mb-2 text-dark">{{ $version->notes }}</p>
                                @endif

                                @if ($version->media->isNotEmpty())
                                    <div class="row g-2 mb-3">
                                        @foreach ($version->media as $media)
                                            <div class="col-4 col-sm-3 col-md-2">
                                                <img
                                                    src="{{ asset('storage/' . $media->file_path) }}"
                                                    alt="Foto progres #{{ $version->version_number }}"
                                                    class="photo-thumb border"
                                                    data-lightbox-src="{{ asset('storage/' . $media->file_path) }}"
                                                    data-lightbox-caption="Laporan Progres #{{ $version->version_number }} — {{ $version->created_at->format('d M Y') }}"
                                                >
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($version->items->isNotEmpty())
                                    <div class="bg-light rounded-3 p-2 px-3">
                                        <div class="small text-muted fw-semibold mb-1">Status pekerjaan saat laporan ini:</div>
                                        @foreach ($version->items as $vItem)
                                            <div class="d-flex justify-content-between align-items-center py-1 small border-bottom border-white">
                                                <span>{{ $vItem->description }}</span>
                                                <x-status-badge :status="$vItem->status" />
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- TAB 3: Ringkasan & Riwayat Pembayaran --}}
    <div class="tab-pane fade" id="pane-pembayaran" role="tabpanel">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-1 small">
                    <span class="text-muted">Status Pelunasan</span>
                    <span class="fw-semibold {{ $remaining <= 0 ? 'text-success' : 'text-primary' }}">{{ $paidPercent }}% Terbayar</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar {{ $remaining <= 0 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $paidPercent }}%"></div>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Biaya Proyek</span>
                    <span class="fw-semibold">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Sudah Dibayar</span>
                    <span class="fw-semibold text-success">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between pt-2 mt-2 border-top fs-6 fw-bold">
                    <span>Sisa Tagihan</span>
                    <span class="{{ $remaining > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $remaining > 0 ? 'Rp ' . number_format($remaining, 0, ',', '.') : 'Lunas' }}
                    </span>
                </div>

                <div class="mt-3 pt-3 border-top">
                    <a href="{{ route('customer.projects.invoice', $project) }}" class="btn btn-outline-primary btn-sm w-100" target="_blank">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Unduh Invoice & Bukti Bayar (PDF)
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Riwayat Pembayaran</div>
            <div class="list-group list-group-flush">
                @forelse ($project->payments as $payment)
                    <div class="list-group-item py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $payment->label }}</div>
                            <div class="small text-muted">
                                {{ $payment->payment_date->format('d M Y') }}
                                @if ($payment->method)
                                    • {{ ucfirst($payment->method) }}
                                @endif
                            </div>
                        </div>
                        <span class="fw-semibold text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">Belum ada pembayaran yang tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Lightbox Modal untuk Foto Progres --}}
<div class="modal fade" id="photoLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-white border-0">
            <div class="modal-header border-0 py-2">
                <span class="small opacity-75" id="lightboxCaption">Foto Progres</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 text-center">
                <img src="" id="lightboxImg" alt="Foto Progres" class="img-fluid" style="max-height: 78vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Lightbox Foto Progres
        const lightboxModalEl = document.getElementById('photoLightboxModal');
        const lightboxImg = document.getElementById('lightboxImg');
        const lightboxCaption = document.getElementById('lightboxCaption');
        const lightboxModal = lightboxModalEl ? new bootstrap.Modal(lightboxModalEl) : null;

        document.querySelectorAll('[data-lightbox-src]').forEach((img) => {
            img.addEventListener('click', () => {
                if (!lightboxModal) return;
                lightboxImg.src = img.dataset.lightboxSrc;
                lightboxCaption.textContent = img.dataset.lightboxCaption || 'Foto Progres';
                lightboxModal.show();
            });
        });

        // Rating Bintang Interaktif
        const ratingInput = document.getElementById('ratingInput');
        const ratingLabel = document.getElementById('ratingLabel');
        const starButtons = document.querySelectorAll('#starRatingGroup .star-btn');
        const labels = {
            1: 'Kurang Puas',
            2: 'Cukup',
            3: 'Baik',
            4: 'Puas',
            5: 'Sangat Puas'
        };

        function paintStars(val) {
            starButtons.forEach((btn) => {
                const v = parseInt(btn.dataset.value, 10);
                btn.classList.toggle('active', v <= val);
            });
            if (ratingLabel) ratingLabel.textContent = labels[val] || '';
        }

        if (ratingInput && starButtons.length) {
            paintStars(parseInt(ratingInput.value || '5', 10));
            starButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const val = parseInt(btn.dataset.value, 10);
                    ratingInput.value = val;
                    paintStars(val);
                });
            });
        }
    });
</script>
@endpush


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Lightbox Foto Progres
        const lightboxModalEl = document.getElementById('photoLightboxModal');
        const lightboxImg = document.getElementById('lightboxImg');
        const lightboxCaption = document.getElementById('lightboxCaption');
        const lightboxModal = lightboxModalEl ? new bootstrap.Modal(lightboxModalEl) : null;

        document.querySelectorAll('[data-lightbox-src]').forEach((img) => {
            img.addEventListener('click', () => {
                if (!lightboxModal) return;
                lightboxImg.src = img.dataset.lightboxSrc;
                lightboxCaption.textContent = img.dataset.lightboxCaption || 'Foto Progres';
                lightboxModal.show();
            });
        });

        // Rating Bintang Interaktif
        const ratingInput = document.getElementById('ratingInput');
        const ratingLabel = document.getElementById('ratingLabel');
        const starButtons = document.querySelectorAll('#starRatingGroup .star-btn');
        const labels = {
            1: 'Kurang Puas',
            2: 'Cukup',
            3: 'Baik',
            4: 'Puas',
            5: 'Sangat Puas'
        };

        function paintStars(val) {
            starButtons.forEach((btn) => {
                const v = parseInt(btn.dataset.value, 10);
                btn.classList.toggle('active', v <= val);
            });
            if (ratingLabel) ratingLabel.textContent = labels[val] || '';
        }

        if (ratingInput && starButtons.length) {
            paintStars(parseInt(ratingInput.value || '5', 10));
            starButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const val = parseInt(btn.dataset.value, 10);
                    ratingInput.value = val;
                    paintStars(val);
                });
            });
        }
    });
</script>
@endpush