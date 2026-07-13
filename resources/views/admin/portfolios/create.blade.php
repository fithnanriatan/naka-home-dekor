@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('page-title', 'Tambah Portofolio')

@section('page-actions')
<a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.portfolios._form')
</form>
@endsection