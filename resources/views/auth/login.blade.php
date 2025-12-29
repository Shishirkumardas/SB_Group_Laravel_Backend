@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-12 max-w-md">
        <h2 class="text-2xl font-bold mb-6">Sign in</h2>
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
            @csrf
            <div>
                <label class="block text-sm">Email</label>
                <input name="email" type="email" class="w-full border rounded p-2" value="{{ old('email') }}" required>
                @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="block text-sm">Password</label>
                <input name="password" type="password" class="w-full border rounded p-2" required>
            </div>
            <div class="flex items-center justify-between">
                <button class="primary-btn">Login</button>
                <a href="{{ route('register') }}" class="text-sm">Create account</a>
            </div>
            @if($errors->any())
                <div class="text-red-600 mt-2">{{ $errors->first() }}</div>
            @endif
        </form>
    </div>
@endsection
