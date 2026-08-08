@extends('layouts.customer')

@section('title', 'Proyek Saya')

@section('content')
<h4 class="mb-3">Halo, {{ auth()->user()->name }} 👋</h4>

<div class="mb-4 row g-3">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total Proyek</div>
                <div class="fs-3 fw-semibold">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Sedang Berjalan</div>
                <div class="fs-3 fw-semibold text-primary">{{ $stats['in_progress'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Selesai</div>
                <div class="fs-3 fw-semibold text-success">{{ $stats['completed'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Daftar Proyek</div>
    <div class="p-0 card-body">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Proyek</th>
                        <th>Status</th>
                        <th>Progres</th>
                        <th>Target Selesai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        @php
                            $total = $project->items->count();
                            $done = $project->items->where('status', 'selesai')->count();
                            $percent = $total > 0 ? round(($done / $total) * 100) : 0;
                        @endphp
                        <tr>
                            <td>{{ $project->name }}</td>
                            <td><x-status-badge :status="$project->status" /></td>
                            <td style="width:180px;">
                                <div class="gap-2 d-flex align-items-center">
                                    <div class="progress flex-grow-1" style="height:6px;">
                                        <div class="progress-bar" style="width:{{ $percent }}%"></div>
                                    </div>
                                    <span class="small text-muted">{{ $percent }}%</span>
                                </div>
                            </td>
                            <td>{{ optional($project->target_date)->format('d M Y') ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('customer.projects.show', $project) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-muted">Anda belum memiliki proyek.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection