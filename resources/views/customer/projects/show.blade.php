@extends('layouts.customer')

@section('title', $project->name)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <h4 class="mb-0">{{ $project->name }}</h4>
    <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="mb-3 card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Informasi Proyek</span>
                <x-status-badge :status="$project->status" />
            </div>
            <div class="card-body">
                @if ($project->description)
                    <p>{{ $project->description }}</p>
                @endif
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-muted small">Alamat</div>
                        <div>{{ $project->address ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Tanggal Mulai</div>
                        <div>{{ optional($project->start_date)->format('d M Y') ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Target Selesai</div>
                        <div>{{ optional($project->target_date)->format('d M Y') ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3 card">
            <div class="card-header">Riwayat Progres</div>
            <div class="card-body">
                @if ($project->versions->isEmpty())
                    <p class="mb-0 text-muted">Belum ada progres yang dicatat untuk proyek ini.</p>
                @else
                    <div class="accordion" id="versionAccordion">
                        @foreach ($project->versions as $version)
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button
                                        class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#version{{ $version->id }}"
                                    >
                                        Versi #{{ $version->version_number }}
                                        <span class="text-muted small ms-2">— {{ $version->created_at->format('d M Y H:i') }}</span>
                                    </button>
                                </h2>
                                <div
                                    id="version{{ $version->id }}"
                                    class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                    data-bs-parent="#versionAccordion"
                                >
                                    <div class="accordion-body">
                                        @if ($version->notes)
                                            <p class="mb-3">{{ $version->notes }}</p>
                                        @endif

                                        <div class="mb-3 table-responsive">
                                            <table class="table mb-0 table-sm">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Uraian</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($version->items as $item)
                                                        <tr>
                                                            <td>{{ $item->description }}</td>
                                                            <td><x-status-badge :status="$item->status" /></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        @if ($version->media->isNotEmpty())
                                            <div class="flex-wrap gap-2 d-flex">
                                                @foreach ($version->media as $media)
                                                    <a href="{{ asset('storage/'.$media->file_path) }}" target="_blank">
                                                        <img
                                                            src="{{ asset('storage/'.$media->file_path) }}"
                                                            alt="Dokumentasi progres"
                                                            style="width:90px;height:90px;object-fit:cover;border-radius:.4rem;"
                                                        >
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if ($project->status === 'completed')
            <div class="card">
                <div class="card-header">Ulasan Anda</div>
                <div class="card-body">
                    @php $myReview = $project->reviews->first(); @endphp
                    @if ($myReview)
                        <div class="mb-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $myReview->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                            @endfor
                        </div>
                        <p class="mb-2">{{ $myReview->comment }}</p>
                        @if ($myReview->is_approved)
                            <span class="badge text-bg-success">Sudah tayang di landing page</span>
                        @else
                            <span class="badge text-bg-secondary">Menunggu persetujuan admin</span>
                        @endif
                    @else
                        <form method="POST" action="{{ route('customer.reviews.store', $project) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select @error('rating') is-invalid @enderror">
                                    <option value="">Pilih rating</option>
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }} - {{ str_repeat('⭐', $i) }}</option>
                                    @endfor
                                </select>
                                @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Komentar</label>
                                <textarea name="comment" rows="3" class="form-control @error('comment') is-invalid @enderror" placeholder="Ceritakan pengalaman Anda...">{{ old('comment') }}</textarea>
                                @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-send me-1"></i>Kirim Ulasan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Pembayaran</div>
            <div class="card-body">
                <div class="mb-1 d-flex justify-content-between">
                    <span class="text-muted">Total Biaya</span>
                    <span>Rp {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="mb-1 d-flex justify-content-between">
                    <span class="text-muted">Sudah Dibayar</span>
                    <span class="text-success">Rp {{ number_format($project->totalPaid(), 0, ',', '.') }}</span>
                </div>
                <div class="pt-2 mt-2 d-flex justify-content-between fw-semibold border-top">
                    <span>Sisa Tagihan</span>
                    <span>Rp {{ number_format($project->remainingBalance(), 0, ',', '.') }}</span>
                </div>

                @if ($project->payments->isEmpty())
                    <p class="mt-3 mb-0 text-muted small">Belum ada pembayaran tercatat.</p>
                @else
                    <hr>
                    @foreach ($project->payments as $payment)
                        <div class="mb-1 d-flex justify-content-between small">
                            <span>{{ $payment->label }} <span class="text-muted">({{ $payment->payment_date->format('d/m/Y') }})</span></span>
                            <span>Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection