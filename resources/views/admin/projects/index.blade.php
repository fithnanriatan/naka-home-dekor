@extends('layouts.admin')

@section('title', 'Proyek')
@section('page-title', 'Daftar Proyek')

@section('page-actions')
<a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i><span class="d-none d-sm-inline">Proyek Baru</span><span class="d-sm-none">Baru</span>
</a>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama proyek, pelanggan, atau WA..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-7 col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Berjalan</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-5 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-primary flex-grow-1">Cari</button>
                @if (request('search') || request('status'))
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if ($projects->isEmpty())
            <div class="text-center p-4">
                <p class="text-muted mb-2">Tidak ada proyek yang cocok dengan pencarian Anda.</p>
                @if (request('search') || request('status'))
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-secondary">Tampilkan Semua</a>
                @endif
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Proyek</th>
                            <th>Pelanggan</th>
                            <th>Status</th>
                            <th class="text-end">Total Biaya</th>
                            <th class="text-end">Sisa Tagihan</th>
                            <th>Dibuat</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            @php $remaining = $project->remainingBalance(); @endphp
                            <tr>
                                <td class="fw-medium">{{ $project->name }}</td>
                                <td>
                                    {{ $project->customer->name }}
                                    <div class="text-muted small">{{ $project->customer->phone }}</div>
                                </td>
                                <td><x-status-badge :status="$project->status" /></td>
                                <td class="text-end">Rp {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end {{ $remaining > 0 ? 'text-danger fw-medium' : 'text-success fw-medium' }}">
                                    {{ $remaining > 0 ? 'Rp ' . number_format($remaining, 0, ',', '.') : 'Lunas' }}
                                </td>
                                <td class="text-muted small">{{ $project->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Stacked Cards --}}
            <div class="list-group list-group-flush d-md-none">
                @foreach ($projects as $project)
                    @php $remaining = $project->remainingBalance(); @endphp
                    <a href="{{ route('admin.projects.show', $project) }}" class="list-group-item list-group-item-action py-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-semibold text-dark">{{ $project->name }}</div>
                            <x-status-badge :status="$project->status" />
                        </div>
                        <div class="small text-muted mb-2">
                            <i class="bi bi-person me-1"></i>{{ $project->customer->name }} • {{ $project->created_at->format('d M Y') }}
                        </div>
                        <div class="d-flex justify-content-between align-items-center small pt-2 border-top">
                            <span class="text-muted">Total: <strong class="text-dark">Rp {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</strong></span>
                            <span class="{{ $remaining > 0 ? 'text-danger fw-semibold' : 'text-success fw-semibold' }}">
                                {{ $remaining > 0 ? 'Sisa Rp ' . number_format($remaining, 0, ',', '.') : 'Lunas' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($projects->hasPages())
                <div class="p-3 border-top">
                    {{ $projects->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
