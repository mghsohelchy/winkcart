@extends('layouts.app')
@section('title','User Dashboard | Winkcart')

@section('content')
  <section class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Welcome, {{ auth()->user()->name }}</h1>
    <div class="bg-white border rounded-xl p-6">
      <p class="text-lg">Total amount of all orders:</p>
      <p class="mt-2 text-3xl font-extrabold">৳{{ number_format($totalAmount, 2) }}</p>
    </div>
  </section>
@endsection
