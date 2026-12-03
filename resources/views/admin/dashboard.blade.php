@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('page-actions')
<a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i><span class="d-none d-sm-inline">Proyek Baru</span><span class="d-sm-none">Proyek</span>
</a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.projects.index') }}" class="card h-100 text-decoration-none text-dark">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Proyek</div>
                <div class="fs-3 fw-bold">{{ $totalProjects }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.projects.index', ['status' => 'in_progress']) }}" class="card h-100 text-decoration-none text-dark">
            <div class="card-body">
                <div class="text-muted small mb-1">Sedang Berjalan</div>
                <div class="fs-3 fw-bold text-primary">{{ $inProgressProjects }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.projects.index', ['status' => 'completed']) }}" class="card h-100 text-decoration-none text-dark">
            <div class="card-body">
                <div class="text-muted small mb-1">Selesai</div>
                <div class="fs-3 fw-bold text-success">{{ $completedProjects }}</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.customers.index') }}" class="card h-100 text-decoration-none text-dark">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pelanggan</div>
                <div class="fs-3 fw-bold">{{ $totalCustomers }}</div>
            </div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Proyek Terbaru</span>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-link btn-sm text-decoration-none p-0">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="card-body p-0">
        @if ($recentProjects->isEmpty())
            <div class="text-center p-4">
                <p class="text-muted mb-3">Belum ada proyek. Mulai dengan membuat proyek pertama Anda.</p>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Buat Proyek Pertama
                </a>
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
                            <th class="text-end">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentProjects as $project)
                            <tr>
                                <td class="fw-medium">{{ $project->name }}</td>
                                <td>{{ $project->customer->name }}</td>
                                <td><x-status-badge :status="$project->status" /></td>
                                <td class="text-end">Rp {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="list-group list-group-flush d-md-none">
                @foreach ($recentProjects as $project)
                    <a href="{{ route('admin.projects.show', $project) }}" class="list-group-item list-group-item-action py-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-semibold text-dark">{{ $project->name }}</div>
                            <x-status-badge :status="$project->status" />
                        </div>
                        <div class="d-flex justify-content-between align-items-center small text-muted">
                            <span><i class="bi bi-person me-1"></i>{{ $project->customer->name }}</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
