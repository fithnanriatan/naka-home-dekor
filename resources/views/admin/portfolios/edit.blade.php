@extends('layouts.admin')

@section('title', 'Ubah Portofolio')
@section('page-title', 'Ubah Portofolio')

@section('page-actions')
<a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Kembali
</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.portfolios._form')
</form>
@endsection