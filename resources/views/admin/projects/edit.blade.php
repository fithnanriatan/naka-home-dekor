@extends('layouts.admin')

@section('title', 'Edit Proyek - ' . $project->name)
@section('page-title', 'Edit Proyek')

@php
    $totalPaid = (float) $project->totalPaid();
    $oldTotal = (float) ($project->total_amount ?? 0);
    $initialItems = old('items', $project->items->map(fn ($item) => [
        'id' => $item->id,
        'description' => $item->description,
        'quantity' => rtrim(rtrim((string) $item->quantity, '0'), '.'),
        'unit' => $item->unit,
        'unit_price' => (float) $item->unit_price,
        'status' => $item->status,
    ])->values()->all());
@endphp

@push('styles')
<style>
    .item-card {
        border: 1px solid #e5e9f0;
        border-radius: .75rem;
        background: #fff;
        padding: 1rem;
        margin-bottom: .75rem;
    }
</style>
@endpush

@section('page-actions')
<a href="{{ route('admin.projects.show', $project) }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
</a>
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger small mb-3">
        <strong>Mohon periksa kembali isian berikut:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.projects.update', $project) }}" id="editProjectForm">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-lg-8">
            {{-- Info Proyek --}}
            <div class="card mb-3">
                <div class="card-header">Informasi Proyek</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-medium">Nama Proyek <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $project->name) }}"
                                required
                            >
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Alamat Lokasi Pengerjaan</label>
                            <input
                                type="text"
                                name="address"
                                class="form-control @error('address') is-invalid @enderror"
                                value="{{ old('address', $project->address) }}"
                                placeholder="Contoh: Perumahan Griya Asri Blok B2"
                            >
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Mulai</label>
                            <input
                                type="date"
                                name="start_date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}"
                            >
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Target Selesai</label>
                            <input
                                type="date"
                                name="target_date"
                                class="form-control @error('target_date') is-invalid @enderror"
                                value="{{ old('target_date', optional($project->target_date)->format('Y-m-d')) }}"
                            >
                            @error('target_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Catatan / Deskripsi</label>
                            <textarea
                                name="description"
                                rows="2"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Catatan warna, material, atau permintaan khusus..."
                            >{{ old('description', $project->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Item Pekerjaan --}}
            <div class="card mb-3">
                <div class="card-header">Rincian Pekerjaan & Harga</div>
                <div class="card-body">
                    <div id="itemsContainer"></div>

                    <button type="button" class="btn btn-outline-primary w-100 mb-3" id="addItemBtn" style="border-style: dashed;">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Item Pekerjaan
                    </button>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light border">
                        <span class="fw-semibold">Total Biaya Baru</span>
                        <span class="fs-5 fw-bold text-primary" id="grandTotal">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan & Tombol Simpan --}}
        <div class="col-lg-4">
            <div class="card sticky-lg-top" style="top: 76px;">
                <div class="card-header">Ringkasan Perubahan</div>
                <div class="card-body small">
                    <div class="mb-2">
                        <div class="text-muted">Pelanggan</div>
                        <div class="fw-semibold">{{ $project->customer->name }}</div>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Total Sebelumnya</span>
                        <span>Rp {{ number_format($oldTotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Sudah Dibayar</span>
                        <span class="text-success fw-medium">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 mt-2 border-top">
                        <span class="fw-semibold">Total Biaya Baru</span>
                        <span class="fw-bold text-primary" id="summaryTotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span class="text-muted">Estimasi Sisa Tagihan</span>
                        <span class="fw-semibold" id="summaryRemaining">Rp 0</span>
                    </div>

                    <div class="alert alert-warning py-2 px-3 mt-3 mb-0 d-none" id="overpaidWarning">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Total biaya baru lebih kecil dari yang sudah dibayar pelanggan.
                    </div>

                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn btn-primary" id="saveProjectBtn">
                            <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-outline-secondary btn-sm">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Modal Konfirmasi jika Total Baru < Sudah Dibayar --}}
<div class="modal fade" id="confirmOverpaidModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Konfirmasi Perubahan Harga
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">
                    Total biaya proyek baru (<strong id="modalNewTotal">Rp 0</strong>) lebih kecil dari total yang sudah dibayar pelanggan
                    (<strong>Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>).
                </p>
                <p class="mb-0 text-muted">
                    Selisih lebih bayar akan tercatat sebesar <strong id="modalDiffAmount" class="text-danger">Rp 0</strong>. Apakah Anda yakin tetap ingin menyimpan perubahan ini?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Periksa Lagi</button>
                <button type="button" class="btn btn-warning btn-sm" id="confirmSaveOverpaidBtn">Ya, Tetap Simpan</button>
            </div>
        </div>
    </div>
</div>

<datalist id="unitPresets">
    <option value="m²">
    <option value="m¹">
    <option value="set">
    <option value="unit">
    <option value="pcs">
    <option value="ls">
</datalist>

<template id="itemCardTemplate">
    <div class="item-card item-row">
        <input type="hidden" name="items[__INDEX__][id]" class="item-id" value="">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge text-bg-light border item-label">Item #1</span>
                <span class="badge item-status-badge d-none"></span>
            </div>
            <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 remove-item">
                <i class="bi bi-trash me-1"></i>Hapus
            </button>
        </div>
        <div class="row g-2">
            <div class="col-12">
                <label class="form-label small text-muted mb-1">Nama Pekerjaan / Item <span class="text-danger">*</span></label>
                <input type="text" name="items[__INDEX__][description]" class="form-control form-control-sm item-desc" placeholder="Contoh: Kabinet Atas HPL Taco" required>
            </div>
            <div class="col-4 col-md-3">
                <label class="form-label small text-muted mb-1">Qty <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0.01" name="items[__INDEX__][quantity]" class="form-control form-control-sm item-qty" value="1" required>
            </div>
            <div class="col-8 col-md-3">
                <label class="form-label small text-muted mb-1">Satuan <span class="text-danger">*</span></label>
                <input type="text" list="unitPresets" name="items[__INDEX__][unit]" class="form-control form-control-sm item-unit" placeholder="m² / set / pcs" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small text-muted mb-1">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Rp</span>
                    <input type="text" inputmode="numeric" class="form-control item-price-display" placeholder="0">
                    <input type="hidden" name="items[__INDEX__][unit_price]" class="item-price" value="0">
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top small">
            <span class="text-muted">Subtotal</span>
            <span class="fw-semibold item-amount">Rp 0</span>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
(function () {
    const totalPaid = {{ $totalPaid }};
    const initialItems = @json($initialItems);
    const form = document.getElementById('editProjectForm');
    const itemsContainer = document.getElementById('itemsContainer');
    const template = document.getElementById('itemCardTemplate');
    const addItemBtn = document.getElementById('addItemBtn');
    const grandTotalEl = document.getElementById('grandTotal');
    const summaryTotalEl = document.getElementById('summaryTotal');
    const summaryRemainingEl = document.getElementById('summaryRemaining');
    const overpaidWarningEl = document.getElementById('overpaidWarning');
    const confirmModalEl = document.getElementById('confirmOverpaidModal');
    const confirmSaveBtn = document.getElementById('confirmSaveOverpaidBtn');

    let itemIndex = 0;
    let currentGrandTotal = 0;
    let bypassOverpaidConfirm = false;

    const statusBadgeMap = {
        persiapan: { label: 'Persiapan', cls: 'text-bg-secondary' },
        proses: { label: 'Proses', cls: 'text-bg-primary' },
        selesai: { label: 'Selesai', cls: 'text-bg-success' },
        ditunda: { label: 'Ditunda', cls: 'text-bg-warning' }
    };

    function formatRupiah(value) {
        return 'Rp ' + Math.round(value || 0).toLocaleString('id-ID');
    }

    function formatNumberInput(numStr) {
        const clean = String(numStr || '').replace(/\D/g, '');
        if (!clean) return '';
        return Number(clean).toLocaleString('id-ID');
    }

    function parseNumberInput(str) {
        const clean = String(str || '').replace(/\D/g, '');
        return clean ? parseFloat(clean) : 0;
    }

    function renumberItems() {
        const rows = itemsContainer.querySelectorAll('.item-row');
        rows.forEach((row, i) => {
            const label = row.querySelector('.item-label');
            if (label) label.textContent = `Item #${i + 1}`;
            const removeBtn = row.querySelector('.remove-item');
            if (removeBtn) removeBtn.classList.toggle('d-none', rows.length <= 1);
        });
    }

    function recalcRow(row) {
        const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        row.querySelector('.item-amount').textContent = formatRupiah(qty * price);
    }

    function recalcGrandTotal() {
        let total = 0;
        itemsContainer.querySelectorAll('.item-row').forEach((row) => {
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            total += qty * price;
        });

        currentGrandTotal = total;
        const formatted = formatRupiah(total);
        grandTotalEl.textContent = formatted;
        summaryTotalEl.textContent = formatted;

        const remaining = total - totalPaid;
        if (remaining > 0) {
            summaryRemainingEl.textContent = formatRupiah(remaining);
            summaryRemainingEl.className = 'fw-semibold text-danger';
            overpaidWarningEl.classList.add('d-none');
        } else if (remaining === 0) {
            summaryRemainingEl.textContent = 'Lunas';
            summaryRemainingEl.className = 'fw-semibold text-success';
            overpaidWarningEl.classList.add('d-none');
        } else {
            summaryRemainingEl.textContent = 'Lebih bayar ' + formatRupiah(Math.abs(remaining));
            summaryRemainingEl.className = 'fw-semibold text-warning';
            overpaidWarningEl.classList.remove('d-none');
        }
    }

    function addRow(prefill) {
        const html = template.innerHTML.replaceAll('__INDEX__', itemIndex);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        const row = wrapper.firstElementChild;

        const idInput = row.querySelector('.item-id');
        const descInput = row.querySelector('.item-desc');
        const qtyInput = row.querySelector('.item-qty');
        const unitInput = row.querySelector('.item-unit');
        const priceDisplay = row.querySelector('.item-price-display');
        const priceHidden = row.querySelector('.item-price');
        const statusBadge = row.querySelector('.item-status-badge');

        if (prefill) {
            if (prefill.id) idInput.value = prefill.id;
            descInput.value = prefill.description ?? '';
            qtyInput.value = prefill.quantity ?? 1;
            unitInput.value = prefill.unit ?? '';
            const rawPrice = Math.round(parseFloat(prefill.unit_price || 0));
            priceHidden.value = rawPrice;
            priceDisplay.value = rawPrice > 0 ? rawPrice.toLocaleString('id-ID') : '';

            if (prefill.status && statusBadgeMap[prefill.status]) {
                statusBadge.textContent = statusBadgeMap[prefill.status].label;
                statusBadge.classList.add(statusBadgeMap[prefill.status].cls);
                statusBadge.classList.remove('d-none');
            }
        }

        itemsContainer.appendChild(row);
        recalcRow(row);
        renumberItems();

        qtyInput.addEventListener('input', () => {
            recalcRow(row);
            recalcGrandTotal();
        });

        priceDisplay.addEventListener('input', () => {
            const numeric = parseNumberInput(priceDisplay.value);
            priceHidden.value = numeric;
            priceDisplay.value = numeric > 0 ? formatNumberInput(numeric) : '';
            recalcRow(row);
            recalcGrandTotal();
        });

        row.querySelector('.remove-item').addEventListener('click', () => {
            if (itemsContainer.querySelectorAll('.item-row').length > 1) {
                row.remove();
                renumberItems();
                recalcGrandTotal();
            }
        });

        itemIndex++;
    }

    addItemBtn.addEventListener('click', () => {
        addRow();
        recalcGrandTotal();
        itemsContainer.lastElementChild?.querySelector('.item-desc')?.focus();
    });

    form.addEventListener('submit', (e) => {
        if (!bypassOverpaidConfirm && totalPaid > 0 && currentGrandTotal < totalPaid) {
            e.preventDefault();
            document.getElementById('modalNewTotal').textContent = formatRupiah(currentGrandTotal);
            document.getElementById('modalDiffAmount').textContent = formatRupiah(totalPaid - currentGrandTotal);
            new bootstrap.Modal(confirmModalEl).show();
        }
    });

    confirmSaveBtn?.addEventListener('click', () => {
        bypassOverpaidConfirm = true;
        form.submit();
    });

    if (initialItems.length > 0) {
        initialItems.forEach((item) => addRow(item));
    } else {
        addRow();
    }
    recalcGrandTotal();
})();
</script>
@endpush
