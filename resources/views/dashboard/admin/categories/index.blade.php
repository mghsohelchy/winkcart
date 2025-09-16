@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/dashboard-admin.css') }}">
@endpush

@section('content')
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="mb-0">Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">New Category</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- IMPORTANT: correct include path --}}
  @include('dashboard.admin.categories.table', ['categories' => $categories ?? collect()])
</div>
@endsection
