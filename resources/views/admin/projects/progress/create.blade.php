@extends('layouts.admin')

@section('title', 'Catat Progres - ' . $project->name)
@section('page-title', 'Catat Laporan Progres')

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
                <div class="card-header">1. Status Pekerjaan Saat Ini</div>
                <div class="card-body d-flex flex-column gap-2">
                    @foreach ($project->items as $index => $item)
                        @php $selectedStatus = old('items.' . $index . '.status', $item->status); @endphp
                        <div class="border rounded-3 p-3 bg-light">
                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold small">{{ $item->description }}</span>
                                <span class="text-muted small">{{ rtrim(rtrim($item->quantity, '0'), '.') }} {{ $item->unit }}</span>
                            </div>
                            <div class="btn-group btn-group-sm w-100" role="group">
                                @foreach (['persiapan' => 'Persiapan', 'proses' => 'Proses', 'selesai' => 'Selesai', 'ditunda' => 'Ditunda'] as $value => $label)
                                    <input
                                        type="radio"
                                        class="btn-check"
                                        name="items[{{ $index }}][status]"
                                        id="status_{{ $index }}_{{ $value }}"
                                        value="{{ $value }}"
                                        @checked($selectedStatus === $value)
                                    >
                                    <label class="btn btn-outline-primary" for="status_{{ $index }}_{{ $value }}">{{ $label }}</label>
                                @endforeach
                            </div>
                            @error('items.' . $index . '.status')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mb-3 card">
                <div class="card-header">2. Apa yang dikerjakan hari ini?</div>
                <div class="card-body">
                    <textarea
                        name="notes"
                        rows="3"
                        class="form-control @error('notes') is-invalid @enderror"
                        placeholder="Contoh: Pemasangan rangka rak selesai, mulai proses finishing cat."
                    >{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3 card">
                <div class="card-header">3. Foto Dokumentasi</div>
                <div class="card-body">
                    <input
                        type="file"
                        name="photos[]"
                        id="pagePhotoInput"
                        multiple
                        accept="image/*"
                        class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror"
                    >
                    <div class="form-text">Bisa pilih beberapa foto sekaligus (JPG/PNG, maks. 5MB per foto).</div>
                    @error('photos')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @error('photos.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div id="pagePhotoPreview" class="d-flex flex-wrap gap-2 mt-3"></div>
                </div>
            </div>

            <div class="gap-2 d-flex justify-content-end">
                <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Simpan Laporan Progres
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
                <div class="text-muted small">Laporan Progres berikutnya: <strong>#{{ $nextVersionNumber }}</strong></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('pagePhotoInput')?.addEventListener('change', function () {
        const preview = document.getElementById('pagePhotoPreview');
        if (!preview) return;
        preview.innerHTML = '';
        Array.from(this.files || []).forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.width = '84px';
            img.style.height = '84px';
            img.style.objectFit = 'cover';
            img.className = 'rounded border';
            preview.appendChild(img);
        });
    });
</script>
@endpush
