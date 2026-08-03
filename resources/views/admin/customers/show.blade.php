@extends('layouts.admin')

@section('title', $customer->name)
@section('page-title', 'Detail Customer')

@section('page-actions')
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Data Customer</div>
                <div class="card-body">
                    <div class="gap-2 mb-3 d-flex align-items-center">
                        <span class="avatar-circle"
                            style="width:48px;height:48px;font-size:1.1rem;">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                        <div>
                            <div class="fw-semibold">{{ $customer->name }}</div>
                            <div class="text-muted small">{{ '@' . $customer->username }}</div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="text-muted small">No. WhatsApp</div>
                        <div>{{ $customer->phone ?? '-' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="text-muted small">Email</div>
                        <div>{{ $customer->email ?? '-' }}</div>
                    </div>
                    <a class="btn btn-outline-success btn-sm w-100" target="_blank"
                        href="https://wa.me/{{ preg_replace('/\D/', '', $customer->phone) }}">
                        <i class="bi bi-whatsapp me-1"></i>Chat WhatsApp
                    </a>
                    <button type="button" class="btn btn-outline-warning btn-sm w-100 mt-2" data-bs-toggle="modal"
                        data-bs-target="#resetPasswordModal">
                        <i class="bi bi-key me-1"></i>Reset Password
                    </button>
                    {{-- @if ($customer->phone)
                        <a class="btn btn-outline-success btn-sm w-100" target="_blank"
                            href="https://wa.me/{{ preg_replace('/\D/', '', $customer->phone) }}">
                            <i class="bi bi-whatsapp me-1"></i>Chat WhatsApp
                        </a>
                    @endif --}}
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Proyek ({{ $customer->projects->count() }})</div>
                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Proyek</th>
                                    <th>Status</th>
                                    <th class="text-end">Total Biaya</th>
                                    <th>Target Selesai</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customer->projects as $project)
                                    <tr>
                                        <td>{{ $project->name }}</td>
                                        <td><x-status-badge :status="$project->status" /></td>
                                        <td class="text-end">Rp
                                            {{ number_format($project->total_amount ?? 0, 0, ',', '.') }}</td>
                                        <td>{{ optional($project->target_date)->format('d M Y') ?? '-' }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.projects.show', $project) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-muted">Belum ada proyek untuk
                                            customer ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Reset Password --}}
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.customers.password.store', $customer) }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Reset Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">
                            Password baru akan digenerate otomatis untuk <strong>{{ $customer->name }}</strong>
                            ({{ '@' . $customer->username }}). Password lama <strong>tidak akan berlaku lagi</strong> setelah
                            ini.
                            Pastikan kamu langsung mengirim password baru ke customer via WhatsApp.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-key me-1"></i>Ya, Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
