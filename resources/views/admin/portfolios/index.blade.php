@extends('layouts.admin')

@section('title', 'Manajemen Portofolio')
@section('page-title', 'Manajemen Portofolio')

@section('page-actions')
    <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Portofolio
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <form method="GET" class="row g-2">
                <div class="col-sm-6 col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                        placeholder="Cari judul portofolio...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                    @if (request('search'))
                        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px;">Cover</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th class="text-center">Jml Gambar</th>
                            <th>Proyek</th>
                            <th class="text-center">Unggulan</th>
                            <th class="text-center">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($portfolios as $portfolio)
                            <tr>
                                <td>
                                    @if ($portfolio->coverImage)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($portfolio->coverImage->image_path) }}"
                                            style="width:52px;height:52px;object-fit:cover;border-radius:.4rem;">
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{{ $portfolio->title }}</td>
                                <td>{{ $portfolio->category ?? '-' }}</td>
                                <td class="text-center">{{ $portfolio->images_count ?? $portfolio->images()->count() }}</td>
                                <td>
                                    @if ($portfolio->project)
                                        <a
                                            href="{{ route('admin.projects.show', $portfolio->project) }}">{{ $portfolio->project->name }}</a>
                                    @else
                                        <span class="text-muted">Manual</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <i
                                        class="bi {{ $portfolio->is_featured ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                                </td>
                                <td class="text-center">
                                    @if ($portfolio->is_active)
                                        <span class="badge rounded-pill text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}"
                                        class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus portofolio ini beserta seluruh gambarnya?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-muted text-center py-4">Belum ada portofolio.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($portfolios->hasPages())
            <div class="card-footer bg-white">{{ $portfolios->links() }}</div>
        @endif
    </div>
@endsection
