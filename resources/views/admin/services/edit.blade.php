@extends('layouts.admin')

@section('title', 'Ubah Layanan')
@section('page-title', 'Ubah Layanan')

@section('page-actions')
<a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.services._form')
</form>
@endsection