<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Data Layanan</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $service?->title) }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $service?->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Layanan</label>
                    <div class="mb-2">
                        <img id="imagePreview"
                            src="{{ $service?->image ? \Illuminate\Support\Facades\Storage::url($service->image) : '' }}"
                            class="rounded {{ $service?->image ? '' : 'd-none' }}"
                            style="width:100px;height:100px;object-fit:cover;">
                    </div>
                    <input type="file" name="image" accept="image/*"
                        class="form-control @error('image') is-invalid @enderror" onchange="previewImage(this)">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($service?->image)
                        <div class="form-check mt-2">
                            <input type="checkbox" name="image_remove" value="1" class="form-check-input"
                                id="imageRemove">
                            <label class="form-check-label small" for="imageRemove">Hapus gambar ini</label>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Status</div>
            <div class="card-body">
                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                        @checked(old('is_active', $service?->is_active ?? true))>
                    <label class="form-check-label" for="isActive">Aktif (tampil di landing page)</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>Simpan
    </button>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove('d-none');
        }
    }
</script>
@endpush