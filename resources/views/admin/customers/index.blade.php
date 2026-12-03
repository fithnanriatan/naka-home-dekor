@extends('layouts.admin')

@section('title', 'Pelanggan')
@section('page-title', 'Daftar Pelanggan')

@section('page-actions')
<a href="{{ route('admin.customers.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-person-plus me-1"></i><span class="d-none d-sm-inline">Tambah Pelanggan</span><span class="d-sm-none">Tambah</span>
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-sm-7 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, username, atau no. WhatsApp...">
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                @if (request('search'))
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
    <div class="p-0 card-body">
        @if ($customers->isEmpty())
            <div class="py-4 text-center text-muted">Belum ada pelanggan terdaftar.</div>
        @else
            {{-- Desktop Table --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>No. WhatsApp</th>
                            <th>Email</th>
                            <th class="text-center">Proyek</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td>
                                    <div class="gap-2 d-flex align-items-center">
                                        <span class="avatar-circle">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                        <span class="fw-medium">{{ $customer->name }}</span>
                                    </div>
                                </td>
                                <td><code>{{ $customer->username }}</code></td>
                                <td>{{ $customer->phone ?? '-' }}</td>
                                <td class="text-muted small">{{ $customer->email ?? '-' }}</td>
                                <td class="text-center"><span class="badge text-bg-light border">{{ $customer->projects_count }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Stacked Cards --}}
            <div class="list-group list-group-flush d-md-none">
                @foreach ($customers as $customer)
                    <a href="{{ route('admin.customers.show', $customer) }}" class="list-group-item list-group-item-action py-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar-circle">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-dark text-truncate">{{ $customer->name }}</div>
                                <div class="small text-muted text-truncate">
                                    <code>{{ '@' . $customer->username }}</code> • {{ $customer->phone ?? '-' }}
                                </div>
                            </div>
                            <span class="badge text-bg-light border">{{ $customer->projects_count }} proyek</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    @if ($customers->hasPages())
        <div class="bg-white card-footer">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection
