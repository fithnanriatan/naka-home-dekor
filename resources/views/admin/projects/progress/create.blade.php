@extends('layouts.admin')

@section('title', 'Update Progres - '.$project->name)
@section('page-title', 'Update Progres Proyek')

@section('page-actions')
<a href="{{ route('admin.projects.show', $project) }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
</a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.projects.progress.store', $project) }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3 card">
                <div class="card-header">Status Item Pekerjaan</div>
                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Uraian</th>
                                    <th class="text-end">Qty</th>
                                    <th>Satuan</th>
                                    <th>Status Saat Ini</th>
                                    <th style="width: 190px;">Status Baru</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($project->items as $index => $item)
                                    <tr>
                                        <td>
                                            {{ $item->description }}
                                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                        </td>
                                        <td class="text-end">{{ rtrim(rtrim($item->quantity, '0'), '.') }}</td>
                                        <td>{{ $item->unit }}</td>
                                        <td><x-status-badge :status="$item->status" /></td>
                                        <td>
                                            <select
                                                name="items[{{ $index }}][status]"
                                                class="form-select form-select-sm @error('items.'.$index.'.status') is-invalid @enderror"
                                            >
                                                @foreach (['persiapan' => 'Persiapan', 'proses' => 'Proses', 'selesai' => 'Selesai', 'ditunda' => 'Ditunda'] as $value => $label)
                                                    <option value="{{ $value }}" @selected(old('items.'.$index.'.status', $item->status) === $value)>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('items.'.$index.'.status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mb-3 card">
                <div class="card-header">Catatan Versi</div>
                <div class="card-body">
                    <textarea
                        name="notes"
                        rows="3"
                        class="form-control @error('notes') is-invalid @enderror"
                        placeholder="Contoh: Pemasangan rangka rak selesai, mulai proses finishing cat."
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3 card">
                <div class="card-header">Foto Dokumentasi</div>
                <div class="card-body">
                    <input
                        type="file"
                        name="photos[]"
                        multiple
                        accept="image/*"
                        class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror"
                    >
                    <div class="form-text">Bisa pilih beberapa foto sekaligus (JPG/PNG, maks. 5MB per foto).</div>
                    @error('photos')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('photos.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="gap-2 d-flex justify-content-end">
                <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Simpan Progres
                </button>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Info Proyek</div>
            <div class="card-body">
                <div class="fw-semibold">{{ $project->name }}</div>
                <div class="mb-2 text-muted small">{{ $project->customer->name }}</div>
                <div class="text-muted small">Versi berikutnya: <strong>#{{ $nextVersionNumber }}</strong></div>
            </div>
        </div>
    </div>
</div>
@endsection