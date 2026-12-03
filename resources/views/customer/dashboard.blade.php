@extends('layouts.customer')

@section('title', 'Proyek Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}</h4>
        <p class="text-muted small mb-0">Pilih proyek di bawah untuk melihat progres terbaru, foto pengerjaan, dan rincian pembayaran.</p>
    </div>
    <a
        href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin NAKA HOME DEKOR, saya ' . auth()->user()->name . ' ingin menanyakan proyek saya.') }}"
        target="_blank"
        class="btn btn-success btn-sm"
    >
        <i class="bi bi-whatsapp me-1"></i> Hubungi Admin
    </a>
</div>

<div class="row g-2 g-sm-3 mb-4">
    <div class="col-4">
        <div class="card h-100">
            <div class="card-body py-3 text-center text-sm-start">
                <div class="text-muted small">Total</div>
                <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card h-100">
            <div class="card-body py-3 text-center text-sm-start">
                <div class="text-muted small">Berjalan</div>
                <div class="fs-4 fw-bold text-primary">{{ $stats['in_progress'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card h-100">
            <div class="card-body py-3 text-center text-sm-start">
                <div class="text-muted small">Selesai</div>
                <div class="fs-4 fw-bold text-success">{{ $stats['completed'] }}</div>
            </div>
        </div>
    </div>
</div>

@if ($projects->isEmpty())
    <div class="card">
        <div class="card-body py-5 text-center">
            <i class="bi bi-house-gear fs-1 text-muted d-block mb-2"></i>
            <h6 class="fw-semibold">Belum Ada Proyek Terdaftar</h6>
            <p class="text-muted small mb-3">Proyek Anda akan otomatis muncul di sini setelah dicatat oleh tim NAKA HOME DEKOR.</p>
            <a
                href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin NAKA HOME DEKOR, saya ingin konsultasi proyek interior.') }}"
                target="_blank"
                class="btn btn-success btn-sm"
            >
                <i class="bi bi-whatsapp me-1"></i> Konsultasi via WhatsApp
            </a>
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach ($projects as $project)
            @php
                $totalItems = $project->items->count();
                $doneItems = $project->items->where('status', 'selesai')->count();
                $percent = $totalItems > 0 ? round(($doneItems / $totalItems) * 100) : 0;
                $remaining = $project->remainingBalance();
            @endphp
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h5 class="h6 fw-bold mb-0">{{ $project->name }}</h5>
                            <x-status-badge :status="$project->status" />
                        </div>

                        @if ($project->address)
                            <div class="small text-muted mb-3">
                                <i class="bi bi-geo-alt me-1"></i>{{ $project->address }}
                            </div>
                        @endif

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Progres Pekerjaan</span>
                                <span class="fw-semibold text-primary">{{ $percent }}% ({{ $doneItems }}/{{ $totalItems }})</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between small text-muted mb-3 mt-auto pt-2 border-top">
                            <span>Target: <strong class="text-dark">{{ optional($project->target_date)->format('d M Y') ?? '-' }}</strong></span>
                            <span>
                                @if ($remaining > 0)
                                    Sisa: <strong class="text-danger">Rp {{ number_format($remaining, 0, ',', '.') }}</strong>
                                @else
                                    <strong class="text-success"><i class="bi bi-check-circle me-1"></i>Lunas</strong>
                                @endif
                            </span>
                        </div>

                        <a href="{{ route('customer.projects.show', $project) }}" class="btn btn-primary btn-sm w-100">
                            Pantau Progres & Foto <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
