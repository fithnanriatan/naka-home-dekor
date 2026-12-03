@extends('layouts.admin')

@section('title', 'Manajemen Ulasan')
@section('page-title', 'Manajemen Ulasan')

@section('content')
    <div class="card">
        <div class="card-header">
            <form method="GET" class="row g-2">
                <div class="col-sm-6 col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Disembunyikan</option>
                        <option value="displayed" {{ request('status') === 'displayed' ? 'selected' : '' }}>Ditampilkan</option>
                    </select>
                </div>
                @if (request('status'))
                    <div class="col-auto">
                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                @endif
            </form>
        </div>
        <div class="p-0 card-body">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Proyek</th>
                            <th class="text-center">Rating</th>
                            <th>Komentar</th>
                            <th class="text-center">Tampil di Landing Page</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reviews as $review)
                            <tr>
                                <td>{{ $review->customer?->username ?: $review->customer?->name ?: '-' }}</td>
                                <td>
                                    @if ($review->project)
                                        <a href="{{ route('admin.projects.show', $review->project) }}">{{ $review->project->name }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $review->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                                    @endfor
                                </td>
                                <td style="max-width:320px;">{{ $review->comment }}</td>
                                <td class="text-center">
                                    @if ($review->is_approved)
                                        <span class="badge rounded-pill text-bg-success">Ya</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Tidak</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    @if ($review->is_approved)
                                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="action" value="hide">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye-slash"></i> Sembunyikan
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="action" value="show">
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-eye"></i> Tampilkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-muted">Belum ada ulasan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($reviews->hasPages())
            <div class="bg-white card-footer">{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
