@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan')
@section('page-title', 'Manajemen Pelanggan')

@section('page-actions')
<a href="{{ route('admin.customers.create') }}" class="btn btn-primary btn-sm">
    <i class="bi bi-person-plus me-1"></i>Tambah Customer
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-sm-6 col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama, username, atau no. WhatsApp...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                @if (request('search'))
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
    <div class="p-0 card-body">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>No. WhatsApp</th>
                        <th>Email</th>
                        <th class="text-center">Jumlah Proyek</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>
                                <div class="gap-2 d-flex align-items-center">
                                    <span class="avatar-circle">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                    <span>{{ $customer->name }}</span>
                                </div>
                            </td>
                            <td><code>{{ $customer->username }}</code></td>
                            <td>{{ $customer->phone ?? '-' }}</td>
                            <td>{{ $customer->email ?? '-' }}</td>
                            <td class="text-center">{{ $customer->projects_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-muted">Belum ada customer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($customers->hasPages())
        <div class="bg-white card-footer">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection