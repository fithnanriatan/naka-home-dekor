@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Proyek</div>
                <div class="fs-3 fw-bold">{{ $totalProjects }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Sedang Berjalan</div>
                <div class="fs-3 fw-bold text-primary">{{ $inProgressProjects }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Selesai</div>
                <div class="fs-3 fw-bold text-success">{{ $completedProjects }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Customer</div>
                <div class="fs-3 fw-bold">{{ $totalCustomers }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        Proyek Terbaru
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Proyek Baru
        </a>
    </div>
    <div class="card-body p-0">
        @if ($recentProjects->isEmpty())
            <p class="text-muted p-4 mb-0">Belum ada proyek. Mulai dengan membuat proyek pertama Anda.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Proyek</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentProjects as $project)
                            <tr>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->customer->name }}</td>
                                <td><x-status-badge :status="$project->status" /></td>
                                <td class="text-end">Rp {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
