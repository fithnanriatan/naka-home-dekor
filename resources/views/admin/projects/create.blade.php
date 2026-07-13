@extends('layouts.admin')

@section('title', 'Proyek Baru')
@section('page-title', 'Buat Proyek Baru')

@php
    $defaultMode = old('customer_mode', $customers->isEmpty() ? 'new' : 'existing');
@endphp

@section('content')
<form method="POST" action="{{ route('admin.projects.store') }}" id="projectForm">
    @csrf

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Data Customer</div>
                <div class="card-body">
                    <div class="btn-group mb-3" role="group">
                        <input type="radio" class="btn-check" name="customer_mode" id="modeExisting" value="existing"
                               {{ $defaultMode === 'existing' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary" for="modeExisting">Customer Sudah Ada</label>

                        <input type="radio" class="btn-check" name="customer_mode" id="modeNew" value="new"
                               {{ $defaultMode === 'new' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary" for="modeNew">Customer Baru</label>
                    </div>

                    <div id="existingCustomerFields">
                        <label class="form-label">Pilih Customer</label>
                        <select name="customer_id" class="form-select">
                            <option value="">-- Pilih Customer --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} — {{ $customer->phone }}
                                </option>
                            @endforeach
                        </select>
                        @if ($customers->isEmpty())
                            <div class="form-text text-warning">Belum ada customer terdaftar. Pilih "Customer Baru" di atas.</div>
                        @endif
                    </div>

                    <div id="newCustomerFields" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Customer</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. WhatsApp</label>
                            <input type="text" name="customer_phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('customer_phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-muted">(opsional)</span></label>
                            <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}">
                        </div>
                        <div class="col-12">
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>Akun customer (username & password) akan dibuat otomatis dan ditampilkan setelah proyek disimpan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Detail Proyek</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Proyek</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Rak Dapur Custom - Bu Sari">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi <span class="text-muted">(opsional)</span></label>
                            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat <span class="text-muted">(opsional)</span></label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Mulai <span class="text-muted">(opsional)</span></label>
                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Target Selesai <span class="text-muted">(opsional)</span></label>
                            <input type="date" name="target_date" class="form-control" value="{{ old('target_date') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    Item Pekerjaan
                    <button type="button" class="btn btn-sm btn-primary" id="addItemBtn">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Item
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:200px">Uraian</th>
                                    <th style="width:100px">Qty</th>
                                    <th style="width:120px">Satuan</th>
                                    <th style="width:160px">Harga Satuan</th>
                                    <th style="width:160px" class="text-end">Jumlah</th>
                                    <th style="width:40px"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody"></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-semibold">Total</td>
                                    <td class="text-end fw-semibold" id="grandTotal">Rp 0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Simpan Proyek
                    </button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

<template id="itemRowTemplate">
    <tr class="item-row">
        <td><input type="text" name="items[__INDEX__][description]" class="form-control form-control-sm" required></td>
        <td><input type="number" step="0.01" min="0.01" name="items[__INDEX__][quantity]" class="form-control form-control-sm item-qty" required></td>
        <td><input type="text" name="items[__INDEX__][unit]" class="form-control form-control-sm" placeholder="pcs/m2/set" required></td>
        <td><input type="number" step="0.01" min="0" name="items[__INDEX__][unit_price]" class="form-control form-control-sm item-price" required></td>
        <td class="text-end item-amount">Rp 0</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-item"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
(function () {
    // Toggle mode customer (sudah ada / baru)
    const modeExisting = document.getElementById('modeExisting');
    const modeNew = document.getElementById('modeNew');
    const existingFields = document.getElementById('existingCustomerFields');
    const newFields = document.getElementById('newCustomerFields');

    function syncCustomerMode() {
        const isNew = modeNew.checked;
        newFields.classList.toggle('d-none', !isNew);
        existingFields.classList.toggle('d-none', isNew);
    }
    modeExisting.addEventListener('change', syncCustomerMode);
    modeNew.addEventListener('change', syncCustomerMode);
    syncCustomerMode();

    // Baris item pekerjaan dinamis
    const itemsBody = document.getElementById('itemsBody');
    const template = document.getElementById('itemRowTemplate');
    const addItemBtn = document.getElementById('addItemBtn');
    const grandTotalEl = document.getElementById('grandTotal');
    const oldItems = @json(old('items', []));
    let itemIndex = 0;

    function formatRupiah(value) {
        return 'Rp ' + (value || 0).toLocaleString('id-ID', { maximumFractionDigits: 0 });
    }

    function recalcRow(row) {
        const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        row.querySelector('.item-amount').textContent = formatRupiah(qty * price);
    }

    function recalcGrandTotal() {
        let total = 0;
        itemsBody.querySelectorAll('.item-row').forEach((row) => {
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            total += qty * price;
        });
        grandTotalEl.textContent = formatRupiah(total);
    }

    function addRow(prefill) {
        const html = template.innerHTML.replaceAll('__INDEX__', itemIndex);
        const wrapper = document.createElement('tbody');
        wrapper.innerHTML = html;
        const row = wrapper.firstElementChild;

        if (prefill) {
            row.querySelector('input[name*="[description]"]').value = prefill.description ?? '';
            row.querySelector('.item-qty').value = prefill.quantity ?? '';
            row.querySelector('input[name*="[unit]"]').value = prefill.unit ?? '';
            row.querySelector('.item-price').value = prefill.unit_price ?? '';
        }

        itemsBody.appendChild(row);
        recalcRow(row);

        row.querySelectorAll('.item-qty, .item-price').forEach((input) => {
            input.addEventListener('input', () => {
                recalcRow(row);
                recalcGrandTotal();
            });
        });

        row.querySelector('.remove-item').addEventListener('click', () => {
            row.remove();
            recalcGrandTotal();
        });

        itemIndex++;
    }

    addItemBtn.addEventListener('click', () => {
        addRow();
        recalcGrandTotal();
    });

    // Isi ulang baris dari input sebelumnya jika validasi gagal, atau mulai dengan satu baris kosong
    if (oldItems.length > 0) {
        oldItems.forEach((item) => addRow(item));
    } else {
        addRow();
    }
    recalcGrandTotal();
})();
</script>
@endpush
