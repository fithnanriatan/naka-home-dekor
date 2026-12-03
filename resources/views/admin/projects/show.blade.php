@extends('layouts.admin')

@section('title', $project->name)
@section('page-title', 'Detail Proyek')

@php
    $totalItems = $project->items->count();
    $completedItems = $project->items->where('status', \App\Models\ProjectItem::STATUS_SELESAI)->count();
    $unfinishedItems = $totalItems - $completedItems;
    $progressPercent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
    $remainingBalance = (float) $project->remainingBalance();
    $totalAmount = (float) ($project->total_amount ?? 0);
    $totalPaid = (float) $project->totalPaid();
    $paidPercent = $totalAmount > 0 ? min(100, round(($totalPaid / $totalAmount) * 100)) : 0;

    $waDigits = preg_replace('/\D/', '', $project->customer->phone ?? '');
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62' . substr($waDigits, 1);
    }
    $reviewRequestText = "Halo {$project->customer->name}, terima kasih telah mempercayakan proyek \"{$project->name}\" kepada NAKA HOME DEKOR. Jika berkenan, mohon berikan ulasan singkat di portal pelanggan kami: " . route('login');
@endphp

@push('styles')
<style>
    .status-chip-group .btn {
        font-size: .78rem;
        padding: .3rem .55rem;
    }
    .status-chip-group .btn-check:not(:checked) + .btn-outline-primary:not(:hover) {
        background-color: #fff;
    }
    .photo-thumb-admin {
        width: 84px;
        height: 84px;
        object-fit: cover;
        border-radius: .5rem;
        cursor: pointer;
    }
</style>
@endpush

@section('page-actions')
    @if ($project->status === \App\Models\Project::STATUS_IN_PROGRESS)
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#updateProgressDrawer">
            <i class="bi bi-camera me-1"></i><span class="d-none d-sm-inline">Catat Progres</span><span class="d-sm-none">Progres</span>
        </button>
        <button type="button" class="btn btn-outline-primary btn-sm d-none d-md-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
            <i class="bi bi-wallet2 me-1"></i>Pembayaran
        </button>
    @endif
    <div class="dropdown">
        <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="dropdown" aria-label="Menu lainnya">
            <i class="bi bi-three-dots-vertical"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            @if ($project->status === \App\Models\Project::STATUS_IN_PROGRESS)
                <li>
                    <a class="dropdown-item" href="{{ route('admin.projects.edit', $project) }}">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Proyek & Item
                    </a>
                </li>
                <li class="d-md-none">
                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                        <i class="bi bi-wallet2 me-2 text-primary"></i>Catat Pembayaran
                    </button>
                </li>
            @endif
            <li>
                <a class="dropdown-item" href="{{ route('admin.projects.invoice', $project) }}" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Unduh Invoice (PDF)
                </a>
            </li>
            @if ($project->status === \App\Models\Project::STATUS_IN_PROGRESS)
                <li>
                    <button type="button" class="dropdown-item text-success" data-bs-toggle="modal" data-bs-target="#completeProjectModal">
                        <i class="bi bi-check-circle me-2"></i>Selesaikan Proyek
                    </button>
                </li>
                <li>
                    <button type="button" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#cancelProjectModal">
                        <i class="bi bi-x-circle me-2"></i>Batalkan Proyek
                    </button>
                </li>
            @elseif ($project->status === \App\Models\Project::STATUS_COMPLETED)
                <li>
                    <a class="dropdown-item text-primary" href="{{ route('admin.portfolios.create', ['project_id' => $project->id]) }}">
                        <i class="bi bi-images me-2"></i>Jadikan Portofolio
                    </a>
                </li>
            @endif
            <li><hr class="dropdown-divider"></li>
            <li>
                <button type="button" class="dropdown-item text-warning" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                    <i class="bi bi-key me-2"></i>Reset Password Pelanggan
                </button>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('admin.projects.index') }}">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </li>
        </ul>
    </div>
@endsection

@section('content')
    {{-- Banner Status Selesai / Dibatalkan --}}
    @if ($project->status === \App\Models\Project::STATUS_COMPLETED)
        <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <i class="bi bi-patch-check-fill me-1"></i>
                <strong>Proyek Selesai!</strong> Bagikan hasil pengerjaan ini ke portofolio atau minta ulasan pelanggan.
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.portfolios.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-images me-1"></i>Jadikan Portofolio
                </a>
                @if ($waDigits)
                    <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode($reviewRequestText) }}" target="_blank" class="btn btn-sm btn-success">
                        <i class="bi bi-whatsapp me-1"></i>Minta Ulasan via WA
                    </a>
                @endif
            </div>
        </div>
    @elseif ($project->status === \App\Models\Project::STATUS_CANCELLED)
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-x-circle-fill"></i>
            <div>
                <strong>Proyek Dibatalkan.</strong> Data riwayat progres dan pembayaran tetap tersimpan sebagai arsip.
            </div>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            {{-- Info & Progress Bar --}}
            <div class="mb-3 card">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <span class="fw-bold">{{ $project->name }}</span>
                    <x-status-badge :status="$project->status" />
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Progres Pekerjaan ({{ $completedItems }}/{{ $totalItems }} selesai)</span>
                            <span class="fw-bold text-primary">{{ $progressPercent }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>

                    @if ($project->description)
                        <p class="small text-muted mb-3">{{ $project->description }}</p>
                    @endif

                    <div class="row g-3 small">
                        <div class="col-12 col-md-4">
                            <div class="text-muted">Alamat</div>
                            <div class="fw-medium">{{ $project->address ?? '-' }}</div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="text-muted">Tanggal Mulai</div>
                            <div class="fw-medium">{{ optional($project->start_date)->format('d M Y') ?? '-' }}</div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="text-muted">Target Selesai</div>
                            <div class="fw-medium">{{ optional($project->target_date)->format('d M Y') ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rincian Item Pekerjaan --}}
            <div class="mb-3 card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Rincian Pekerjaan</span>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="offcanvas" data-bs-target="#updateProgressDrawer">
                        <i class="bi bi-arrow-repeat me-1"></i>Catat Progres
                    </button>
                </div>
                <div class="p-0 card-body">
                    {{-- Desktop Table --}}
                    <div class="table-responsive d-none d-md-block">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Pekerjaan</th>
                                    <th class="text-end">Qty</th>
                                    <th>Satuan</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Subtotal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($project->items as $item)
                                    <tr>
                                        <td class="fw-medium">{{ $item->description }}</td>
                                        <td class="text-end">{{ rtrim(rtrim($item->quantity, '0'), '.') }}</td>
                                        <td>{{ $item->unit }}</td>
                                        <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                                        <td><x-status-badge :status="$item->status" /></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-4 text-center text-muted">Belum ada item pekerjaan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-semibold">Total Biaya</td>
                                    <td class="text-end fw-bold text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Mobile Card List --}}
                    <div class="list-group list-group-flush d-md-none">
                        @forelse ($project->items as $item)
                            <div class="list-group-item py-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div class="fw-semibold">{{ $item->description }}</div>
                                    <x-status-badge :status="$item->status" />
                                </div>
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>{{ rtrim(rtrim($item->quantity, '0'), '.') }} {{ $item->unit }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                                    <span class="fw-semibold text-dark">Rp {{ number_format($item->amount, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-muted small">Belum ada item pekerjaan.</div>
                        @endforelse
                        <div class="list-group-item bg-light d-flex justify-content-between fw-bold">
                            <span>Total Biaya</span>
                            <span class="text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Riwayat Laporan Progres --}}
            <div class="card">
                <div class="card-header">Riwayat Laporan Progres</div>
                <div class="card-body">
                    @if ($project->versions->isEmpty())
                        <div class="text-center py-3">
                            <p class="text-muted small mb-2">Belum ada laporan progres. Tambahkan foto & catatan pertama agar pelanggan bisa mulai memantau.</p>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="offcanvas" data-bs-target="#updateProgressDrawer">
                                <i class="bi bi-camera me-1"></i>Catat Progres Pertama
                            </button>
                        </div>
                    @else
                        <div class="accordion" id="versionAccordion">
                            @foreach ($project->versions as $version)
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                            type="button" data-bs-toggle="collapse"
                                            data-bs-target="#version{{ $version->id }}">
                                            <span class="fw-semibold">Laporan Progres #{{ $version->version_number }}</span>
                                            <span class="text-muted small ms-2">
                                                — {{ $version->created_at->format('d M Y H:i') }}
                                            </span>
                                        </button>
                                    </h2>
                                    <div id="version{{ $version->id }}"
                                        class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                        data-bs-parent="#versionAccordion">
                                        <div class="accordion-body">
                                            @if ($version->notes)
                                                <p class="mb-3">{{ $version->notes }}</p>
                                            @endif

                                            @if ($version->media->isNotEmpty())
                                                <div class="flex-wrap gap-2 d-flex mb-3">
                                                    @foreach ($version->media as $media)
                                                        <img
                                                            src="{{ asset('storage/' . $media->file_path) }}"
                                                            alt="Foto progres #{{ $version->version_number }}"
                                                            class="photo-thumb-admin border"
                                                            data-lightbox-src="{{ asset('storage/' . $media->file_path) }}"
                                                            data-lightbox-caption="Laporan Progres #{{ $version->version_number }} — {{ $version->created_at->format('d M Y H:i') }}"
                                                        >
                                                    @endforeach
                                                </div>
                                            @endif

                                            <div class="bg-light rounded-3 p-2 px-3">
                                                @foreach ($version->items as $vItem)
                                                    <div class="d-flex justify-content-between align-items-center py-1 small border-bottom border-white">
                                                        <span>{{ $vItem->description }}</span>
                                                        <x-status-badge :status="$vItem->status" />
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pelanggan & Pembayaran --}}
        <div class="col-lg-4">
            <div class="mb-3 card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pelanggan</span>
                    <a href="{{ route('admin.customers.show', $project->customer) }}" class="small text-decoration-none">Detail</a>
                </div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $project->customer->name }}</div>
                    <div class="text-muted small mb-1"><code>{{ '@' . $project->customer->username }}</code></div>
                    <div class="mb-2 text-muted small">{{ $project->customer->phone ?? '-' }}</div>
                    @if ($project->customer->email)
                        <div class="mb-2 text-muted small">{{ $project->customer->email }}</div>
                    @endif
                    <div class="d-grid gap-2 mt-3">
                        @if ($waDigits)
                            <a class="btn btn-outline-success btn-sm" target="_blank" href="https://wa.me/{{ $waDigits }}">
                                <i class="bi bi-whatsapp me-1"></i>Chat WhatsApp
                            </a>
                        @endif
                        <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                            <i class="bi bi-key me-1"></i>Reset Password Akun
                        </button>
                    </div>
                </div>
            </div>

            <div class="mb-3 card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pembayaran</span>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                        <i class="bi bi-plus-lg me-1"></i>Catat
                    </button>
                </div>
                <div class="card-body">
                    <div class="progress mb-3" style="height: 6px;">
                        <div class="progress-bar {{ $remainingBalance <= 0 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $paidPercent }}%"></div>
                    </div>

                    <div class="mb-1 d-flex justify-content-between small">
                        <span class="text-muted">Total Biaya</span>
                        <span>Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="mb-1 d-flex justify-content-between small">
                        <span class="text-muted">Sudah Dibayar</span>
                        <span class="text-success fw-medium">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-2 mt-2 d-flex justify-content-between fw-bold border-top">
                        <span>Sisa Tagihan</span>
                        <span class="{{ $remainingBalance > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $remainingBalance > 0 ? 'Rp ' . number_format($remainingBalance, 0, ',', '.') : 'Lunas' }}
                        </span>
                    </div>

                    @if ($project->payments->isEmpty())
                        <p class="mt-3 mb-0 text-muted small">Belum ada pembayaran tercatat.</p>
                    @else
                        <hr>
                        @foreach ($project->payments as $payment)
                            <div class="mb-2 d-flex justify-content-between small">
                                <span>
                                    <strong>{{ $payment->label }}</strong>
                                    <span class="text-muted d-block" style="font-size: .75rem;">{{ $payment->payment_date->format('d M Y') }} • {{ ucfirst($payment->method ?? '-') }}</span>
                                </span>
                                <span class="fw-medium">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- OFFCANVAS DRAWER: CATAT PROGRES (TANPA PINDAH HALAMAN) --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="updateProgressDrawer" style="width: 520px; max-width: 100vw;">
        <div class="offcanvas-header border-bottom">
            <div>
                <h5 class="offcanvas-title fs-6 fw-bold mb-0">Catat Laporan Progres #{{ ($project->versions->max('version_number') ?? 0) + 1 }}</h5>
                <div class="small text-muted">{{ $project->name }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <form method="POST" action="{{ route('admin.projects.progress.store', $project) }}" enctype="multipart/form-data" id="progressDrawerForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold small">1. Update Status Pekerjaan</label>
                    <div class="d-flex flex-column gap-2">
                        @foreach ($project->items as $index => $item)
                            @php $selectedStatus = old('items.' . $index . '.status', $item->status); @endphp
                            <div class="border rounded-3 p-2 bg-light">
                                <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                <div class="fw-medium small mb-2">{{ $item->description }}</div>
                                <div class="btn-group btn-group-sm w-100 status-chip-group" role="group">
                                    @foreach (['persiapan' => 'Persiapan', 'proses' => 'Proses', 'selesai' => 'Selesai', 'ditunda' => 'Ditunda'] as $val => $lbl)
                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="items[{{ $index }}][status]"
                                            id="itemStatus_{{ $index }}_{{ $val }}"
                                            value="{{ $val }}"
                                            @checked($selectedStatus === $val)
                                        >
                                        <label class="btn btn-outline-primary" for="itemStatus_{{ $index }}_{{ $val }}">{{ $lbl }}</label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">2. Apa yang dikerjakan hari ini?</label>
                    <textarea
                        name="notes"
                        rows="3"
                        class="form-control @error('notes') is-invalid @enderror"
                        placeholder="Contoh: Pemasangan rangka kabinet atas selesai, besok lanjut finishing HPL."
                    >{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">3. Foto Dokumentasi (Opsional)</label>
                    <input
                        type="file"
                        name="photos[]"
                        id="drawerPhotoInput"
                        multiple
                        accept="image/*"
                        class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror"
                    >
                    <div class="form-text">Bisa pilih beberapa foto sekaligus dari galeri/kamera (maks. 5MB/foto).</div>
                    @error('photos')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @error('photos.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div id="drawerPhotoPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Simpan Laporan Progres
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="offcanvas">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL: CATAT PEMBAYARAN DENGAN QUICK CHIPS & AUTO-FORMAT --}}
    <div class="modal fade" id="addPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.projects.payments.store', $project) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fs-6 fw-bold">Catat Pembayaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Keterangan Pembayaran</label>
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                @foreach (['DP 1', 'DP 2', 'Termin', 'Pelunasan'] as $presetLabel)
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 payment-label-chip" data-label="{{ $presetLabel }}">
                                        {{ $presetLabel }}
                                    </button>
                                @endforeach
                            </div>
                            <input type="text" name="label" id="paymentLabelInput"
                                class="form-control @error('label') is-invalid @enderror" value="{{ old('label') }}"
                                placeholder="Contoh: DP 1, Termin 2, Pelunasan">
                            @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-medium">Metode</label>
                                <select name="method" class="form-select @error('method') is-invalid @enderror">
                                    <option value="transfer" @selected(old('method', 'transfer') === 'transfer')>Transfer</option>
                                    <option value="cash" @selected(old('method') === 'cash')>Tunai (Cash)</option>
                                    <option value="other" @selected(old('method') === 'other')>Lainnya</option>
                                </select>
                                @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-medium">Tanggal</label>
                                <input type="date" name="payment_date"
                                    class="form-control @error('payment_date') is-invalid @enderror"
                                    value="{{ old('payment_date', now()->toDateString()) }}">
                                @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-medium mb-0">Nominal (Rp)</label>
                                @if ($remainingBalance > 0)
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="fillRemainingBtn" data-amount="{{ (int) round($remainingBalance) }}">
                                        Isi sisa (Rp {{ number_format($remainingBalance, 0, ',', '.') }})
                                    </button>
                                @endif
                            </div>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" inputmode="numeric" id="paymentAmountDisplay"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount') ? number_format((float) old('amount'), 0, ',', '.') : '' }}"
                                    placeholder="0">
                                <input type="hidden" name="amount" id="paymentAmountHidden" value="{{ old('amount') }}">
                            </div>
                            @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-medium">Catatan <span class="text-muted">(opsional)</span></label>
                            <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Misal: Transfer BCA a.n. ...">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL: KONFIRMASI SELESAIKAN PROYEK --}}
    @if ($project->status !== \App\Models\Project::STATUS_COMPLETED)
        <div class="modal fade" id="completeProjectModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.projects.complete', $project) }}">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header">
                            <h5 class="modal-title fs-6 fw-bold">Konfirmasi Selesaikan Proyek</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-4"></i>
                                <span class="fw-semibold">
                                    {{ $completedItems }} dari {{ $totalItems }} item pekerjaan telah selesai.
                                </span>
                            </div>

                            @if ($unfinishedItems > 0 || $remainingBalance > 0)
                                <div class="alert alert-warning small">
                                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Perhatian</div>
                                    <ul class="mb-0 ps-3">
                                        @if ($unfinishedItems > 0)
                                            <li>Masih ada <strong>{{ $unfinishedItems }} item</strong> pekerjaan yang belum berstatus Selesai.</li>
                                        @endif
                                        @if ($remainingBalance > 0)
                                            <li>Sisa tagihan sebesar <strong>Rp {{ number_format($remainingBalance, 0, ',', '.') }}</strong> belum dilunasi.</li>
                                        @endif
                                    </ul>
                                </div>
                                <p class="small mb-0">Apakah Anda yakin tetap ingin menandai proyek ini sebagai selesai?</p>
                            @else
                                <p class="small mb-0">Seluruh item pekerjaan telah selesai dan pembayaran telah lunas. Proyek siap ditandai selesai.</p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success btn-sm">Ya, Tandai Selesai</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL: KONFIRMASI BATALKAN PROYEK --}}
    @if ($project->status === \App\Models\Project::STATUS_IN_PROGRESS)
        <div class="modal fade" id="cancelProjectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.projects.cancel', $project) }}">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header">
                            <h5 class="modal-title fs-6 fw-bold text-danger">
                                <i class="bi bi-x-circle me-1"></i>Konfirmasi Batalkan Proyek
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body small">
                            <p class="mb-2">
                                Anda akan membatalkan proyek <strong>{{ $project->name }}</strong>. Setelah dibatalkan, proyek tidak dapat diedit atau dilanjutkan lagi.
                            </p>
                            @if ($totalPaid > 0)
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    <strong>Perhatian:</strong> Pelanggan sudah melakukan pembayaran sebesar
                                    <strong>Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>. Pastikan penyelesaian/pengembalian dana sudah dikoordinasikan.
                                </div>
                            @else
                                <p class="mb-0 text-muted">Data riwayat proyek akan tetap tersimpan sebagai arsip.</p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Kembali</button>
                            <button type="submit" class="btn btn-danger btn-sm">Ya, Batalkan Proyek</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL: RESET PASSWORD PELANGGAN LANGSUNG DARI PROYEK --}}
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.customers.password.store', $project->customer) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fs-6 fw-bold">Reset Password Pelanggan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body small">
                        <p class="mb-0">
                            Password baru akan dibuat otomatis untuk <strong>{{ $project->customer->name }}</strong>
                            (<code>{{ '@' . $project->customer->username }}</code>). Password lama tidak akan berlaku lagi.
                            Setelah reset, popup kirim WhatsApp akan langsung muncul.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning btn-sm">
                            <i class="bi bi-key me-1"></i>Ya, Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL LIGHTBOX FOTO --}}
    <div class="modal fade" id="adminPhotoLightbox" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-white border-0">
                <div class="modal-header border-0 py-2">
                    <span class="small opacity-75" id="adminLightboxCaption">Foto Progres</span>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-0 text-center">
                    <img src="" id="adminLightboxImg" alt="Foto Progres" class="img-fluid" style="max-height: 78vh; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Quick Label Chips Pembayaran
    const labelInput = document.getElementById('paymentLabelInput');
    document.querySelectorAll('.payment-label-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
            if (labelInput) labelInput.value = chip.dataset.label;
        });
    });

    // Auto-Format Rupiah Pembayaran + Isi Sisa Tagihan
    const amountDisplay = document.getElementById('paymentAmountDisplay');
    const amountHidden = document.getElementById('paymentAmountHidden');
    const fillRemainingBtn = document.getElementById('fillRemainingBtn');

    function setAmount(num) {
        const clean = Math.max(0, parseInt(String(num || '').replace(/\D/g, ''), 10) || 0);
        if (amountHidden) amountHidden.value = clean > 0 ? clean : '';
        if (amountDisplay) amountDisplay.value = clean > 0 ? clean.toLocaleString('id-ID') : '';
    }

    amountDisplay?.addEventListener('input', () => setAmount(amountDisplay.value));
    fillRemainingBtn?.addEventListener('click', () => {
        setAmount(fillRemainingBtn.dataset.amount);
        if (labelInput && !labelInput.value.trim()) {
            labelInput.value = 'Pelunasan';
        }
    });

    // Preview Foto Upload di Drawer Progres
    const photoInput = document.getElementById('drawerPhotoInput');
    const photoPreview = document.getElementById('drawerPhotoPreview');
    photoInput?.addEventListener('change', function () {
        if (!photoPreview) return;
        photoPreview.innerHTML = '';
        Array.from(this.files || []).forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.width = '72px';
            img.style.height = '72px';
            img.style.objectFit = 'cover';
            img.className = 'rounded border';
            photoPreview.appendChild(img);
        });
    });

    // Lightbox Foto Progres
    const lbModalEl = document.getElementById('adminPhotoLightbox');
    const lbImg = document.getElementById('adminLightboxImg');
    const lbCaption = document.getElementById('adminLightboxCaption');
    const lbModal = lbModalEl ? new bootstrap.Modal(lbModalEl) : null;

    document.querySelectorAll('[data-lightbox-src]').forEach((img) => {
        img.addEventListener('click', () => {
            if (!lbModal) return;
            lbImg.src = img.dataset.lightboxSrc;
            lbCaption.textContent = img.dataset.lightboxCaption || 'Foto Progres';
            lbModal.show();
        });
    });

    @if ($errors->hasAny(['label', 'method', 'payment_date', 'amount', 'notes']) && ! $errors->hasAny(['photos', 'photos.*', 'items.*']))
        new bootstrap.Modal(document.getElementById('addPaymentModal')).show();
    @elseif ($errors->hasAny(['photos', 'photos.*']) || collect($errors->keys())->contains(fn($k) => str_starts_with($k, 'items.')))
        new bootstrap.Offcanvas(document.getElementById('updateProgressDrawer')).show();
    @endif
});
</script>
@endpush
