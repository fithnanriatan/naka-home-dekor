@extends('layouts.admin')

@section('title', 'Manajemen Proyek')
@section('page-title', 'Manajemen Proyek')

@section('page-actions')
<a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i>Proyek Baru
</a>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama proyek / customer / telepon" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Berjalan</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
            </div>
            @if (request('search') || request('status'))
                <div class="col-md-2">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if ($projects->isEmpty())
            <p class="text-muted p-4 mb-0">Tidak ada proyek yang cocok dengan pencarian Anda.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Proyek</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Sisa Tagihan</th>
                            <th>Dibuat</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>{{ $project->name }}</td>
                                <td>
                                    {{ $project->customer->name }}
                                    <div class="text-muted small">{{ $project->customer->phone }}</div>
                                </td>
                                <td><x-status-badge :status="$project->status" /></td>
                                <td class="text-end">Rp {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($project->remainingBalance(), 0, ',', '.') }}</td>
                                <td>{{ $project->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
