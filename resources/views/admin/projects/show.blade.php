@extends('layouts.admin')

@section('title', $project->name)
@section('page-title', 'Detail Proyek')

@section('page-actions')
    @if($project->status !== \App\Models\Project::STATUS_COMPLETED)
    <button type="button" class="btn btn-success btn-sm me-1" data-bs-toggle="modal" data-bs-target="#completeProjectModal">
        <i class="bi bi-check-circle me-1"></i>Selesaikan Proyek
    </button>
    @endif
    <a href="{{ route('admin.projects.invoice', $project) }}"
       class="btn btn-danger btn-sm me-1"
       target="_blank">
        <i class="bi bi-file-earmark-pdf me-1"></i>Export Invoice PDF
    </a>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="mb-3 card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ $project->name }}</span>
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
                <div class="card-header d-flex justify-content-between align-items-center">
                    Item Pekerjaan
                    <a href="{{ route('admin.projects.progress.create', $project) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-repeat me-1"></i>Update Progres
                    </a>
                </div>
                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Uraian</th>
                                    <th class="text-end">Qty</th>
                                    <th>Satuan</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Jumlah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($project->items as $item)
                                    <tr>
                                        <td>{{ $item->description }}</td>
                                        {{-- quantity di-cast decimal:2 (string "2.00"), rtrim untuk buang angka nol di belakang --}}
                                        <td class="text-end">{{ rtrim(rtrim($item->quantity, '0'), '.') }}</td>
                                        <td>{{ $item->unit }}</td>
                                        <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                                        <td><x-status-badge :status="$item->status" /></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-4 text-center text-muted">Belum ada item pekerjaan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-semibold">Total</td>
                                    <td class="text-end fw-semibold">Rp
                                        {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Riwayat Progres</div>
                <div class="card-body">
                    @if ($project->versions->isEmpty())
                        <p class="mb-0 text-muted">Belum ada riwayat progres. Klik "Update Progres" untuk mencatat progres
                            pertama.</p>
                    @else
                        <div class="accordion" id="versionAccordion">
                            @foreach ($project->versions as $version)
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                            type="button" data-bs-toggle="collapse"
                                            data-bs-target="#version{{ $version->id }}">
                                            Versi #{{ $version->version_number }}
                                            <span class="text-muted small ms-2">
                                                — {{ $version->created_at->format('d M Y H:i') }} oleh
                                                {{ $version->creator->name ?? '-' }}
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
                                                        <a href="{{ asset('storage/' . $media->file_path) }}"
                                                            target="_blank">
                                                            <img src="{{ asset('storage/' . $media->file_path) }}"
                                                                alt="Dokumentasi progres"
                                                                style="width: 90px; height: 90px; object-fit: cover; border-radius: .4rem;">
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
        </div>

        <div class="col-lg-4">
            <div class="mb-3 card">
                <div class="card-header">Customer</div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $project->customer->name }}</div>
                    <div class="mb-2 text-muted small">{{ $project->customer->phone }}</div>
                    @if ($project->customer->email)
                        <div class="mb-2 text-muted small">{{ $project->customer->email }}</div>
                    @endif
                    <a class="btn btn-outline-success btn-sm w-100" target="_blank"
                        href="https://wa.me/{{ preg_replace('/\D/', '', $project->customer->phone) }}">
                        <i class="bi bi-whatsapp me-1"></i>Chat WhatsApp
                    </a>
                </div>
            </div>

            <div class="mb-3 card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    Pembayaran
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                        data-bs-target="#addPaymentModal">
                        <i class="bi bi-plus-lg me-1"></i>Tambah
                    </button>
                </div>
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
                                <span>{{ $payment->label }} <span
                                        class="text-muted">({{ $payment->payment_date->format('d/m/Y') }})</span></span>
                                <span>Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.projects.payments.store', $project) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pembayaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Label</label>
                            <input type="text" name="label"
                                class="form-control @error('label') is-invalid @enderror" value="{{ old('label') }}"
                                placeholder="Contoh: DP I, DP II, Pelunasan">
                            @error('label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Metode</label>
                            <select name="method" class="form-select @error('method') is-invalid @enderror">
                                <option value="">Pilih metode</option>
                                <option value="transfer" @selected(old('method') === 'transfer')>Transfer</option>
                                <option value="cash" @selected(old('method') === 'cash')>Cash</option>
                                <option value="other" @selected(old('method') === 'other')>Lainnya</option>
                            </select>
                            @error('method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="payment_date"
                                class="form-control @error('payment_date') is-invalid @enderror"
                                value="{{ old('payment_date', now()->toDateString()) }}">
                            @error('payment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="number" step="0.01" min="0" name="amount"
                                class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($project->status !== \App\Models\Project::STATUS_COMPLETED)
    <!-- Modal Konfirmasi Selesaikan Proyek -->
    <div class="modal fade" id="completeProjectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.projects.complete', $project) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Selesaikan Proyek</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @php
                            $totalItems = $project->items->count();
                            $completedItems = $project->items->where('status', \App\Models\ProjectItem::STATUS_SELESAI)->count();
                            $unfinishedItems = $totalItems - $completedItems;
                            $remainingBalance = $project->remainingBalance();
                        @endphp

                        <div class="mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success fs-4"></i>
                            <span class="fw-semibold">
                                {{ $completedItems }} dari {{ $totalItems }} item pekerjaan telah selesai.
                            </span>
                        </div>

                        @if($unfinishedItems > 0 || $remainingBalance > 0)
                            <div class="alert alert-warning">
                                <h6 class="alert-heading fw-bold mb-2"><i class="bi bi-exclamation-triangle me-1"></i> Perhatian!</h6>
                                <ul class="mb-0">
                                    @if($unfinishedItems > 0)
                                        <li>Masih ada <strong>{{ $unfinishedItems }} item</strong> pekerjaan yang belum berstatus Selesai.</li>
                                    @endif
                                    @if($remainingBalance > 0)
                                        <li>Sisa tagihan sebesar <strong>Rp {{ number_format($remainingBalance, 0, ',', '.') }}</strong> belum dilunasi.</li>
                                    @endif
                                </ul>
                            </div>
                            <p class="mb-0">Apakah Anda yakin tetap ingin menandai proyek ini sebagai selesai?</p>
                        @else
                            <p class="mb-0">Seluruh item pekerjaan telah selesai dan pembayaran telah lunas. Proyek siap ditandai sebagai selesai.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Ya, Tandai Selesai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endsection
@push('scripts')
@if ($errors->hasAny(['label', 'method', 'payment_date', 'amount', 'notes']))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('addPaymentModal')).show();
    });
</script>
@endif
@endpush