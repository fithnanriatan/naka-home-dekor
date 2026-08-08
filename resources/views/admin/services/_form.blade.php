<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header font-semibold">Data Utama Layanan</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Judul Layanan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $service?->title) }}" placeholder="Contoh: Kitchen Set Custom">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tag Kategori (Badge di Card)</label>
                        <input type="text" name="category_tag" class="form-control @error('category_tag') is-invalid @enderror"
                            value="{{ old('category_tag', $service?->getRawOriginal('category_tag')) }}" placeholder="Contoh: DAPUR MODERN">
                        <div class="form-text">Biarkan kosong untuk otomatisasi berdasarkan judul.</div>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Subtitle / Highlight Tagline</label>
                    <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror"
                        value="{{ old('subtitle', $service?->getRawOriginal('subtitle')) }}" placeholder="Contoh: Modern • Minimalis • Luxury">
                </div>

                <div class="mt-3">
                    <label class="form-label">Deskripsi Singkat (Tampil di Landing Page Card)</label>
                    <textarea name="description" rows="2" class="form-control @error('description') is-invalid @enderror"
                        placeholder="Deskripsi ringkas yang menarik...">{{ old('description', $service?->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <label class="form-label">Deskripsi Lengkap (Tampil di Halaman Detail)</label>
                    <textarea name="full_description" rows="4" class="form-control @error('full_description') is-invalid @enderror"
                        placeholder="Penjelasan menyeluruh mengenai proses, keunggulan, dan solusi layanan...">{{ old('full_description', $service?->getRawOriginal('full_description')) }}</textarea>
                </div>

                <div class="mt-3">
                    <label class="form-label">Gambar Utama Layanan (Background Card & Detail Hero)</label>
                    <div class="mb-2">
                        <img id="imagePreview"
                            src="{{ $service?->image ? \Illuminate\Support\Facades\Storage::url($service->image) : '' }}"
                            class="rounded {{ $service?->image ? '' : 'd-none' }}"
                            style="width:140px;height:90px;object-fit:cover;">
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

        <div class="card mb-3">
            <div class="card-header font-semibold">Spesifikasi Layanan (Detail Page Checklist ✔)</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">✔ Material Yang Digunakan</label>
                        <input type="text" name="material" class="form-control"
                            value="{{ old('material', $service?->getRawOriginal('material')) }}" placeholder="Contoh: Plywood 18mm Fin. HPL Taco">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">✔ Pilihan Warna</label>
                        <input type="text" name="colors" class="form-control"
                            value="{{ old('colors', $service?->getRawOriginal('colors')) }}" placeholder="Contoh: Custom Palette (Woodgrain, Matte, Gold)">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">✔ Jenis Finishing</label>
                        <input type="text" name="finishing" class="form-control"
                            value="{{ old('finishing', $service?->getRawOriginal('finishing')) }}" placeholder="Contoh: HPL Premium / Cat Duco Semi Gloss">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">✔ Garansi</label>
                        <input type="text" name="warranty" class="form-control"
                            value="{{ old('warranty', $service?->getRawOriginal('warranty')) }}" placeholder="Contoh: Garansi Struktur 2 Tahun">
                    </div>
                    <div class="col-12">
                        <label class="form-label">✔ Estimasi Pengerjaan</label>
                        <input type="text" name="estimation" class="form-control"
                            value="{{ old('estimation', $service?->getRawOriginal('estimation')) }}" placeholder="Contoh: 14 - 21 Hari Kerja">
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header font-semibold">Galeri Project (Dokumentasi Foto Max 4)</div>
            <div class="card-body">
                <p class="text-muted small mb-3">Unggah hingga 4 foto dokumentasi hasil pengerjaan project untuk ditampilkan di bagian <strong>Galeri Project</strong> pada halaman detail layanan.</p>
                
                <div class="row g-3">
                    @php
                        $currentGallery = old('gallery_images', $service?->gallery_images ?? []);
                        if (!is_array($currentGallery)) $currentGallery = [];
                    @endphp

                    @for($i = 0; $i < 4; $i++)
                        @php
                            $imgPath = $currentGallery[$i] ?? null;
                            $imgUrl = $imgPath 
                                ? (str_starts_with($imgPath, 'http') ? $imgPath : \Illuminate\Support\Facades\Storage::url($imgPath))
                                : null;
                        @endphp
                        <div class="col-md-6 col-lg-3">
                            <div class="border rounded p-3 text-center bg-light h-100 position-relative">
                                <span class="badge bg-secondary mb-2 d-inline-block">Foto {{ $i + 1 }}</span>
                                
                                <div class="mb-2 overflow-hidden rounded bg-white border d-flex align-items-center justify-content-center" style="height: 110px;">
                                    <img id="galleryPreview{{ $i }}" 
                                         src="{{ $imgUrl ?? '' }}" 
                                         class="w-100 h-100 object-fit-cover {{ $imgUrl ? '' : 'd-none' }}">
                                    <div id="galleryPlaceholder{{ $i }}" class="text-muted small p-2 {{ $imgUrl ? 'd-none' : '' }}">
                                        <i class="bi bi-image fs-3 d-block"></i>
                                        Kosong
                                    </div>
                                </div>

                                <input type="file" 
                                       name="gallery_images[{{ $i }}]" 
                                       accept="image/*" 
                                       class="form-control form-control-sm mb-2" 
                                       onchange="previewGalleryImage(this, {{ $i }})">

                                @if($imgPath)
                                    <div class="form-check text-start mt-2">
                                        <input type="checkbox" 
                                               name="remove_gallery_images[]" 
                                               value="{{ $i }}" 
                                               class="form-check-input" 
                                               id="removeGallery{{ $i }}">
                                        <label class="form-check-label text-danger small" for="removeGallery{{ $i }}">Hapus Foto {{ $i + 1 }}</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header font-semibold">Status & Urutan</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Urutan Tampil (Order)</label>
                    <input type="number" name="order_number" class="form-control" value="{{ old('order_number', $service?->order_number ?? 0) }}" min="0">
                </div>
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
        <i class="bi bi-check-lg me-1"></i>Simpan Layanan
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

    function previewGalleryImage(input, index) {
        const preview = document.getElementById('galleryPreview' + index);
        const placeholder = document.getElementById('galleryPlaceholder' + index);
        if (input.files && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove('d-none');
            if (placeholder) placeholder.classList.add('d-none');
        }
    }
</script>
@endpush