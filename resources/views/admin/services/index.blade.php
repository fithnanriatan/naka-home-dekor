@extends('layouts.admin')

@section('title', 'Manajemen Layanan')
@section('page-title', 'Manajemen Layanan')

@section('page-actions')
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Layanan
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px;">Gambar</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Urutan</th>
                            <th class="text-center">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td>
                                    @if ($service->image)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($service->image) }}"
                                            style="width:48px;height:48px;object-fit:cover;border-radius:.4rem;">
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{{ $service->title }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($service->description, 60) }}
                                </td>
                                <td class="text-center">{{ $service->order_number }}</td>
                                <td class="text-center">
                                    @if ($service->is_active)
                                        <span class="badge rounded-pill text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                        class="d-inline" onsubmit="return confirm('Hapus layanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted text-center py-4">Belum ada layanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($services->hasPages())
            <div class="card-footer bg-white">{{ $services->links() }}</div>
        @endif
    </div>
@endsection
