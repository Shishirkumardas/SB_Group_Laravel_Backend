@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold">Dashboard</h2>
        <p class="mt-4">Welcome, {{ $user->name }} ({{ $user->email }})</p>
        <div class="mt-6">
            <a href="{{ route('home') }}" class="secondary-btn">Go to site</a>
        </div>
    </div>
@endsection
