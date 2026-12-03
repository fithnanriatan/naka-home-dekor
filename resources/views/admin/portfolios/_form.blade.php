@php
    $isEdit = filled($portfolio);
    $prefillProject = $prefillProject ?? null;
    $selectedProjectId = old('project_id', $portfolio?->project_id ?? $prefillProject?->id);
    $defaultTitle = old('title', $portfolio?->title ?? $prefillProject?->name);
    $defaultDescription = old('description', $portfolio?->description ?? $prefillProject?->description);
    $defaultClientName = old('client_name', $portfolio?->client_name ?? $prefillProject?->customer?->name);
    $defaultLocation = old('location', $portfolio?->location ?? $prefillProject?->address);
    $defaultCompletedAt = old('completed_at', $portfolio?->completed_at ?? ($prefillProject ? now()->locale('id')->translatedFormat('F Y') : null));
@endphp

@if ($errors->any() && ($errors->has('images') || $errors->has('images.*') || $errors->has('cover_index')))
    <div class="alert alert-danger mb-3">
        <ul class="mb-0 ps-3">
            @foreach ($errors->get('images') as $message)
                <li>{{ $message }}</li>
            @endforeach
            @foreach ($errors->get('images.*') as $messages)
                @foreach ((array) $messages as $message)
                    <li>{{ $message }}</li>
                @endforeach
            @endforeach
            @foreach ($errors->get('cover_index') as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Data Portofolio</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Kaitkan dengan Proyek Selesai (opsional)</label>
                    <select name="project_id" id="projectSelect"
                        class="form-select @error('project_id') is-invalid @enderror">
                        <option value="">-- Manual (tanpa proyek) --</option>
                        @foreach ($completedProjects as $cp)
                            <option value="{{ $cp['id'] }}" @selected($selectedProjectId == $cp['id'])>
                                {{ $cp['name'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Pilih proyek untuk menampilkan galeri foto progres — klik foto untuk
                        menambahkannya ke daftar gambar di bawah.</div>
                </div>

                <div id="gallerySection" class="mb-3 d-none">
                    <label class="form-label small text-muted">Galeri Foto Progres Proyek (klik untuk
                        menambahkan)</label>
                    <div id="galleryThumbs" class="d-flex flex-wrap gap-2"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ $defaultTitle }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ $defaultDescription }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Klien (opsional)</label>
                        <input type="text" name="client_name" class="form-control @error('client_name') is-invalid @enderror"
                            value="{{ $defaultClientName }}" placeholder="Contoh: Bpk. Hendra">
                        @error('client_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Lokasi (opsional)</label>
                        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                            value="{{ $defaultLocation }}" placeholder="Contoh: BSD City, Tangerang">
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Selesai (opsional)</label>
                        <input type="text" name="completed_at" class="form-control @error('completed_at') is-invalid @enderror"
                            value="{{ $defaultCompletedAt }}" placeholder="Contoh: Mei 2024">
                        @error('completed_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="category"
                            class="form-control @error('category') is-invalid @enderror"
                            value="{{ old('category', $portfolio?->category) }}"
                            placeholder="Contoh: Kitchen Set, Bedroom">
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="order_number" min="0"
                            class="form-control @error('order_number') is-invalid @enderror"
                            value="{{ old('order_number', $portfolio?->order_number ?? 0) }}">
                        @error('order_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Gambar Portofolio (1-8)</span>
                <button type="button" id="addSlotBtn" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Gambar
                </button>
            </div>
            <div class="card-body">
                <div id="imageSlots"></div>
                <div class="form-text">Pilih satu gambar sebagai <strong>cover</strong> (tampil sebagai thumbnail
                    utama). Label Before/After bersifat opsional.</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Status</div>
            <div class="card-body">
                <div class="form-check form-switch mb-2">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="isFeatured"
                        @checked(old('is_featured', $portfolio?->is_featured ?? false))>
                    <label class="form-check-label" for="isFeatured">Unggulan</label>
                </div>
                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                        @checked(old('is_active', $portfolio?->is_active ?? true))>
                    <label class="form-check-label" for="isActive">Aktif (tampil di landing page)</label>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-first gap-2 mt-3">
    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>Simpan
    </button>
</div>


@push('scripts')
    <script>
        const completedProjectsData = @json($completedProjects);

        @php
            $existingImagesData =
                $portfolio?->images->map(
                    fn($img) => [
                        'id' => $img->id,
                        'url' => \Illuminate\Support\Facades\Storage::url($img->image_path),
                        'type' => $img->type,
                        'is_cover' => $img->is_cover,
                    ],
                ) ?? [];
        @endphp

        const existingImages = @json($existingImagesData);

        const MAX_SLOTS = 8;
        const slotsContainer = document.getElementById('imageSlots');
        const addSlotBtn = document.getElementById('addSlotBtn');
        let slotIndex = 0;

        function typeOptions(selected) {
            return `
            <option value="" ${selected === null || selected === '' ? 'selected' : ''}>Tanpa label</option>
            <option value="before" ${selected === 'before' ? 'selected' : ''}>Before</option>
            <option value="after" ${selected === 'after' ? 'selected' : ''}>After</option>
        `;
        }

        function buildSlot({
            index,
            url,
            isCover,
            type,
            existingId = null,
            galleryPath = null,
            showFileInput = true
        }) {
            const wrapper = document.createElement('div');
            wrapper.className = 'border rounded p-2 mb-2';
            wrapper.dataset.index = index;

            wrapper.innerHTML = `
            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <img src="${url ?? ''}" class="rounded ${url ? '' : 'd-none'}" style="width:64px;height:64px;object-fit:cover;">
                </div>
                <div class="col">
                    ${existingId
                        ? `<input type="hidden" name="images[${index}][existing_id]" value="${existingId}">
                                   <div class="small text-muted">Gambar tersimpan</div>`
                        : galleryPath
                            ? `<input type="hidden" name="images[${index}][gallery_path]" value="${galleryPath}">
                                       <div class="small text-muted">Dari galeri progres proyek</div>`
                            : `<input type="file" name="images[${index}][file]" accept="image/*" class="form-control form-control-sm slot-file">`
                    }
                </div>
                <div class="col-auto">
                    <select name="images[${index}][type]" class="form-select form-select-sm">
                        ${typeOptions(type)}
                    </select>
                </div>
                <div class="col-auto form-check">
                    <input type="radio" name="cover_index" value="${index}" class="form-check-input slot-cover-radio" ${isCover ? 'checked' : ''}>
                    <label class="form-check-label small">Cover</label>
                </div>
                <div class="col-auto">
                    ${existingId
                        ? `<div class="form-check">
                                     <input type="checkbox" name="images[${index}][remove]" value="1" class="form-check-input">
                                     <label class="form-check-label small text-danger">Hapus</label>
                                   </div>`
                        : `<button type="button" class="btn btn-sm btn-outline-danger remove-new-slot">
                                     <i class="bi bi-trash"></i>
                                   </button>`
                    }
                </div>
            </div>
        `;

            const fileInput = wrapper.querySelector('.slot-file');
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    const img = wrapper.querySelector('img');
                    if (this.files && this.files[0]) {
                        img.src = URL.createObjectURL(this.files[0]);
                        img.classList.remove('d-none');
                    }
                });
            }

            const removeBtn = wrapper.querySelector('.remove-new-slot');
            if (removeBtn) {
                removeBtn.addEventListener('click', function() {
                    wrapper.remove();
                    updateAddButtonState();
                });
            }

            return wrapper;
        }

        function currentSlotCount() {
            return slotsContainer.children.length;
        }

        function updateAddButtonState() {
            const disabled = currentSlotCount() >= MAX_SLOTS;
            addSlotBtn.disabled = disabled;
        }

        function ensureCoverChecked() {
            const anyChecked = slotsContainer.querySelector('.slot-cover-radio:checked');
            if (!anyChecked) {
                const first = slotsContainer.querySelector('.slot-cover-radio');
                if (first) first.checked = true;
            }
        }

        function addEmptySlot() {
            if (currentSlotCount() >= MAX_SLOTS) return;
            const el = buildSlot({
                index: slotIndex++,
                url: null,
                isCover: false,
                type: ''
            });
            slotsContainer.appendChild(el);
            ensureCoverChecked();
            updateAddButtonState();
        }

        function addGallerySlot(photo) {
            if (currentSlotCount() >= MAX_SLOTS) return;
            const el = buildSlot({
                index: slotIndex++,
                url: photo.url,
                isCover: false,
                type: '',
                galleryPath: photo.path
            });
            slotsContainer.appendChild(el);
            ensureCoverChecked();
            updateAddButtonState();
        }

        // Render gambar existing (mode edit) saat load pertama.
        existingImages.forEach((img) => {
            const el = buildSlot({
                index: slotIndex++,
                url: img.url,
                isCover: img.is_cover,
                type: img.type,
                existingId: img.id,
            });
            slotsContainer.appendChild(el);
        });
        updateAddButtonState();

        addSlotBtn.addEventListener('click', addEmptySlot);

        document.getElementById('projectSelect').addEventListener('change', function() {
            const project = completedProjectsData.find(p => String(p.id) === String(this.value));
            const gallerySection = document.getElementById('gallerySection');
            const galleryThumbs = document.getElementById('galleryThumbs');
            galleryThumbs.innerHTML = '';

            if (!project || !project.photos.length) {
                gallerySection.classList.add('d-none');
                return;
            }

            gallerySection.classList.remove('d-none');
            project.photos.forEach((photo) => {
                const img = document.createElement('img');
                img.src = photo.url;
                img.title = 'Versi #' + photo.version_number + ' — klik untuk tambahkan';
                img.style.width = '64px';
                img.style.height = '64px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '.4rem';
                img.style.cursor = 'pointer';
                img.addEventListener('click', () => addGallerySlot(photo));
                galleryThumbs.appendChild(img);
            });
        });

        // Kalau belum ada gambar sama sekali (create baru), langsung sediakan 1 slot kosong.
        if (existingImages.length === 0) {
            addEmptySlot();
        }

        // Trigger gallery jika project sudah terpilih
        if (document.getElementById('projectSelect').value) {
            document.getElementById('projectSelect').dispatchEvent(new Event('change'));
        }
    </script>
@endpush
