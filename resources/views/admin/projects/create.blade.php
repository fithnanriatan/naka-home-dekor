@extends('layouts.admin')

@section('title', 'Proyek Baru')
@section('page-title', 'Buat Proyek Baru')

@php
    $defaultMode = old('customer_mode', $customers->isEmpty() ? 'new' : 'existing');
    $hasOptionalProjectFields = filled(old('description')) || filled(old('address')) || filled(old('start_date')) || filled(old('target_date')) || $errors->hasAny(['description', 'address', 'start_date', 'target_date']);
    $initialStep = 1;
    if ($errors->hasAny(['customer_id', 'customer_name', 'customer_phone', 'customer_email'])) {
        $initialStep = 1;
    } elseif ($errors->hasAny(['name', 'description', 'address', 'start_date', 'target_date'])) {
        $initialStep = 2;
    } elseif ($errors->hasAny(['items']) || collect($errors->keys())->contains(fn($k) => str_starts_with($k, 'items.'))) {
        $initialStep = 3;
    }
@endphp

@push('styles')
<style>
    .wizard-stepper {
        display: flex;
        gap: .5rem;
        margin-bottom: 1.25rem;
    }
    .wizard-step-btn {
        flex: 1;
        border: 1px solid #dce4ef;
        background: #fff;
        border-radius: .75rem;
        padding: .7rem .85rem;
        display: flex;
        align-items: center;
        gap: .6rem;
        text-align: left;
        transition: all .15s ease;
    }
    .wizard-step-btn .step-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #eef2f7;
        color: #6b7280;
        font-weight: 700;
        font-size: .82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .wizard-step-btn.active {
        border-color: var(--brand-600);
        background: var(--brand-100);
    }
    .wizard-step-btn.active .step-num {
        background: var(--brand-600);
        color: #fff;
    }
    .wizard-step-btn.completed .step-num {
        background: #198754;
        color: #fff;
    }
    .customer-option-list {
        max-height: 240px;
        overflow-y: auto;
        border: 1px solid #e5e9f0;
        border-radius: .6rem;
    }
    .customer-option-item {
        padding: .65rem .9rem;
        border-bottom: 1px solid #f1f4f9;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background-color .12s ease;
    }
    .customer-option-item:last-child { border-bottom: 0; }
    .customer-option-item:hover { background: #f8fafc; }
    .customer-option-item.selected {
        background: var(--brand-100);
        border-left: 3px solid var(--brand-600);
    }
    .item-card {
        border: 1px solid #e5e9f0;
        border-radius: .75rem;
        background: #fff;
        padding: 1rem;
        margin-bottom: .75rem;
    }
</style>
@endpush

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

{{-- Stepper 3 Langkah --}}
<div class="wizard-stepper" role="tablist">
    <button type="button" class="wizard-step-btn" data-step-nav="1">
        <span class="step-num">1</span>
        <div class="min-w-0">
            <div class="small fw-bold text-dark text-truncate">Pelanggan</div>
            <div class="d-none d-sm-block text-muted" style="font-size: .72rem;">Pilih atau buat baru</div>
        </div>
    </button>
    <button type="button" class="wizard-step-btn" data-step-nav="2">
        <span class="step-num">2</span>
        <div class="min-w-0">
            <div class="small fw-bold text-dark text-truncate">Info Proyek</div>
            <div class="d-none d-sm-block text-muted" style="font-size: .72rem;">Nama & jadwal</div>
        </div>
    </button>
    <button type="button" class="wizard-step-btn" data-step-nav="3">
        <span class="step-num">3</span>
        <div class="min-w-0">
            <div class="small fw-bold text-dark text-truncate">Pekerjaan</div>
            <div class="d-none d-sm-block text-muted" style="font-size: .72rem;">Item & estimasi biaya</div>
        </div>
    </button>
</div>

<form method="POST" action="{{ route('admin.projects.store') }}" id="projectForm" novalidate>
    @csrf

    <div class="row g-3">
        <div class="col-lg-8">
            {{-- LANGKAH 1: DATA PELANGGAN --}}
            <div class="card wizard-pane" data-step="1">
                <div class="card-header">Langkah 1 — Siapa Pelanggannya?</div>
                <div class="card-body">
                    <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="customer_mode" id="modeExisting" value="existing"
                               {{ $defaultMode === 'existing' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary" for="modeExisting">
                            <i class="bi bi-person-check me-1"></i>Pelanggan Terdaftar
                        </label>

                        <input type="radio" class="btn-check" name="customer_mode" id="modeNew" value="new"
                               {{ $defaultMode === 'new' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary" for="modeNew">
                            <i class="bi bi-person-plus me-1"></i>Pelanggan Baru
                        </label>
                    </div>

                    <div id="existingCustomerFields">
                        <input type="hidden" name="customer_id" id="selectedCustomerId" value="{{ old('customer_id') }}">

                        <div class="input-group mb-2">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" id="customerSearchInput" class="form-control" placeholder="Ketik nama atau nomor WhatsApp pelanggan...">
                        </div>

                        @if ($customers->isEmpty())
                            <div class="alert alert-warning small mb-0">
                                Belum ada pelanggan terdaftar. Silakan pilih <strong>Pelanggan Baru</strong> di atas.
                            </div>
                        @else
                            <div class="customer-option-list" id="customerOptionList">
                                @foreach ($customers as $customer)
                                    <div
                                        class="customer-option-item {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}"
                                        data-id="{{ $customer->id }}"
                                        data-name="{{ $customer->name }}"
                                        data-search="{{ strtolower($customer->name . ' ' . ($customer->phone ?? '') . ' ' . $customer->username) }}"
                                    >
                                        <div>
                                            <div class="fw-semibold small text-dark">{{ $customer->name }}</div>
                                            <div class="text-muted" style="font-size: .78rem;">{{ $customer->phone ?? 'Tanpa nomor WA' }}</div>
                                        </div>
                                        <i class="bi bi-check-circle-fill text-primary check-icon {{ (string) old('customer_id') === (string) $customer->id ? '' : 'd-none' }}"></i>
                                    </div>
                                @endforeach
                            </div>
                            <div id="noCustomerMatch" class="text-center p-3 border rounded bg-light d-none mt-2">
                                <div class="small text-muted mb-2">Pelanggan tidak ditemukan.</div>
                                <button type="button" class="btn btn-sm btn-primary" id="switchToNewCustomerBtn">
                                    <i class="bi bi-person-plus me-1"></i>Buat Pelanggan Baru
                                </button>
                            </div>
                        @endif
                    </div>

                    <div id="newCustomerFields" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" id="customerNameInput" class="form-control" placeholder="Contoh: Ibu Sari" value="{{ old('customer_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" name="customer_phone" id="customerPhoneInput" class="form-control" placeholder="081234567890" value="{{ old('customer_phone') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email <span class="text-muted small">(opsional)</span></label>
                            <input type="email" name="customer_email" class="form-control" placeholder="nama@email.com" value="{{ old('customer_email') }}">
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info py-2 px-3 small mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Username & password akan dibuat otomatis dan siap dikirim via WhatsApp setelah proyek disimpan.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
                    <button type="button" class="btn btn-primary btn-sm" data-next-step="2">
                        Lanjut ke Info Proyek <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>

            {{-- LANGKAH 2: INFO PROYEK --}}
            <div class="card wizard-pane d-none" data-step="2">
                <div class="card-header">Langkah 2 — Informasi Proyek</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Proyek <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="projectNameInput"
                            class="form-control form-control-lg"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Kitchen Set Minimalis - Bu Sari"
                        >
                    </div>

                    <button
                        type="button"
                        class="btn btn-link btn-sm text-decoration-none px-0 mb-2"
                        data-bs-toggle="collapse"
                        data-bs-target="#optionalProjectDetails"
                        aria-expanded="{{ $hasOptionalProjectFields ? 'true' : 'false' }}"
                    >
                        <i class="bi bi-sliders me-1"></i> Tambah jadwal, alamat & catatan (opsional)
                    </button>

                    <div class="collapse {{ $hasOptionalProjectFields ? 'show' : '' }}" id="optionalProjectDetails">
                        <div class="row g-3 pt-2 border-top">
                            <div class="col-12">
                                <label class="form-label small">Alamat Lokasi Pengerjaan</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Contoh: Perumahan Griya Asri Blok B2">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Target Selesai</label>
                                <input type="date" name="target_date" class="form-control" value="{{ old('target_date') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Catatan / Deskripsi Singkat</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Catatan warna, material, atau permintaan khusus...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-prev-step="1">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" data-next-step="3">
                        Lanjut ke Rincian Pekerjaan <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>

            {{-- LANGKAH 3: ITEM PEKERJAAN --}}
            <div class="card wizard-pane d-none" data-step="3">
                <div class="card-header">Langkah 3 — Rincian Pekerjaan & Biaya</div>
                <div class="card-body">
                    <div id="itemsContainer"></div>

                    <button type="button" class="btn btn-outline-primary w-100 mb-3" id="addItemBtn" style="border-style: dashed;">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Item Pekerjaan
                    </button>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light border">
                        <span class="fw-semibold">Total Estimasi Proyek</span>
                        <span class="fs-5 fw-bold text-primary" id="grandTotal">Rp 0</span>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-prev-step="2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i> Simpan Proyek
                    </button>
                </div>
            </div>
        </div>

        {{-- Ringkasan Real-Time (Desktop & Bawah di Mobile) --}}
        <div class="col-lg-4">
            <div class="card sticky-lg-top" style="top: 76px;">
                <div class="card-header">Ringkasan Proyek</div>
                <div class="card-body small">
                    <div class="mb-2">
                        <div class="text-muted">Pelanggan</div>
                        <div class="fw-semibold" id="summaryCustomer">Belum dipilih</div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted">Nama Proyek</div>
                        <div class="fw-semibold" id="summaryProjectName">Belum diisi</div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted">Jumlah Item Pekerjaan</div>
                        <div class="fw-semibold" id="summaryItemCount">1 item</div>
                    </div>
                    <div class="pt-2 mt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-semibold">Total Biaya</span>
                        <span class="fs-6 fw-bold text-primary" id="summaryTotal">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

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
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge text-bg-light border item-label">Item #1</span>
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
    let currentStep = {{ $initialStep }};
    const panes = document.querySelectorAll('.wizard-pane');
    const stepBtns = document.querySelectorAll('[data-step-nav]');

    const modeExisting = document.getElementById('modeExisting');
    const modeNew = document.getElementById('modeNew');
    const existingFields = document.getElementById('existingCustomerFields');
    const newFields = document.getElementById('newCustomerFields');
    const selectedCustomerId = document.getElementById('selectedCustomerId');
    const customerNameInput = document.getElementById('customerNameInput');
    const customerPhoneInput = document.getElementById('customerPhoneInput');
    const projectNameInput = document.getElementById('projectNameInput');

    const summaryCustomer = document.getElementById('summaryCustomer');
    const summaryProjectName = document.getElementById('summaryProjectName');
    const summaryItemCount = document.getElementById('summaryItemCount');
    const summaryTotal = document.getElementById('summaryTotal');

    function updateSummary() {
        if (modeNew.checked) {
            const name = customerNameInput?.value.trim();
            summaryCustomer.textContent = name ? `${name} (Baru)` : 'Pelanggan baru (belum diisi)';
        } else {
            const selectedItem = document.querySelector('.customer-option-item.selected');
            summaryCustomer.textContent = selectedItem ? selectedItem.dataset.name : 'Belum dipilih';
        }
        summaryProjectName.textContent = projectNameInput?.value.trim() || 'Belum diisi';
    }

    function showStep(step) {
        currentStep = step;
        panes.forEach((pane) => {
            pane.classList.toggle('d-none', Number(pane.dataset.step) !== step);
        });
        stepBtns.forEach((btn) => {
            const s = Number(btn.dataset.stepNav);
            btn.classList.toggle('active', s === step);
            btn.classList.toggle('completed', s < step);
        });
        updateSummary();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validateStep(step) {
        if (step === 1) {
            if (modeExisting.checked && !selectedCustomerId?.value) {
                alert('Silakan pilih pelanggan terlebih dahulu, atau pilih "Pelanggan Baru".');
                return false;
            }
            if (modeNew.checked && (!customerNameInput.value.trim() || !customerPhoneInput.value.trim())) {
                alert('Mohon lengkapi Nama Lengkap dan No. WhatsApp pelanggan baru.');
                return false;
            }
        }
        if (step === 2) {
            if (!projectNameInput.value.trim()) {
                alert('Mohon isi Nama Proyek terlebih dahulu.');
                projectNameInput.focus();
                return false;
            }
        }
        return true;
    }

    document.querySelectorAll('[data-next-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                showStep(Number(btn.dataset.nextStep));
            }
        });
    });

    document.querySelectorAll('[data-prev-step]').forEach((btn) => {
        btn.addEventListener('click', () => showStep(Number(btn.dataset.prevStep)));
    });

    stepBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = Number(btn.dataset.stepNav);
            if (target < currentStep || validateStep(currentStep)) {
                showStep(target);
            }
        });
    });

    // Toggle Customer Mode
    function syncCustomerMode() {
        const isNew = modeNew.checked;
        newFields.classList.toggle('d-none', !isNew);
        existingFields.classList.toggle('d-none', isNew);
        updateSummary();
    }
    modeExisting.addEventListener('change', syncCustomerMode);
    modeNew.addEventListener('change', syncCustomerMode);
    customerNameInput?.addEventListener('input', updateSummary);
    projectNameInput?.addEventListener('input', updateSummary);
    syncCustomerMode();

    // Searchable Customer List
    const searchInput = document.getElementById('customerSearchInput');
    const optionItems = document.querySelectorAll('.customer-option-item');
    const noMatchBox = document.getElementById('noCustomerMatch');
    const switchToNewBtn = document.getElementById('switchToNewCustomerBtn');

    optionItems.forEach((item) => {
        item.addEventListener('click', () => {
            optionItems.forEach((el) => {
                el.classList.remove('selected');
                el.querySelector('.check-icon')?.classList.add('d-none');
            });
            item.classList.add('selected');
            item.querySelector('.check-icon')?.classList.remove('d-none');
            if (selectedCustomerId) selectedCustomerId.value = item.dataset.id;
            updateSummary();
        });
    });

    searchInput?.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;
        optionItems.forEach((item) => {
            const matched = !q || item.dataset.search.includes(q);
            item.classList.toggle('d-none', !matched);
            if (matched) visibleCount++;
        });
        noMatchBox?.classList.toggle('d-none', visibleCount > 0);
    });

    switchToNewBtn?.addEventListener('click', () => {
        modeNew.checked = true;
        if (searchInput && customerNameInput && !customerNameInput.value) {
            customerNameInput.value = searchInput.value.trim();
        }
        syncCustomerMode();
    });

    // Dynamic Item Cards + Auto-Format Rupiah
    const itemsContainer = document.getElementById('itemsContainer');
    const template = document.getElementById('itemCardTemplate');
    const addItemBtn = document.getElementById('addItemBtn');
    const grandTotalEl = document.getElementById('grandTotal');
    const oldItems = @json(old('items', []));
    let itemIndex = 0;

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
        summaryItemCount.textContent = `${rows.length} item`;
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
        const formatted = formatRupiah(total);
        grandTotalEl.textContent = formatted;
        summaryTotal.textContent = formatted;
    }

    function addRow(prefill) {
        const html = template.innerHTML.replaceAll('__INDEX__', itemIndex);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        const row = wrapper.firstElementChild;

        const descInput = row.querySelector('.item-desc');
        const qtyInput = row.querySelector('.item-qty');
        const unitInput = row.querySelector('.item-unit');
        const priceDisplay = row.querySelector('.item-price-display');
        const priceHidden = row.querySelector('.item-price');

        if (prefill) {
            descInput.value = prefill.description ?? '';
            qtyInput.value = prefill.quantity ?? 1;
            unitInput.value = prefill.unit ?? '';
            const rawPrice = Math.round(parseFloat(prefill.unit_price || 0));
            priceHidden.value = rawPrice;
            priceDisplay.value = rawPrice > 0 ? rawPrice.toLocaleString('id-ID') : '';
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

    if (oldItems.length > 0) {
        oldItems.forEach((item) => addRow(item));
    } else {
        addRow();
    }
    recalcGrandTotal();
    showStep(currentStep);
})();
</script>
@endpush
