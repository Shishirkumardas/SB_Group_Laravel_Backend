@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-12 max-w-xl">
        <h2 class="text-2xl font-bold mb-6">Create an account</h2>
        <form action="{{ route('register.post') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
            @csrf
            <div>
                <label class="block text-sm">Name</label>
                <input name="name" class="w-full border rounded p-2" value="{{ old('name') }}" required>
                @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="block text-sm">Email</label>
                <input name="email" type="email" class="w-full border rounded p-2" value="{{ old('email') }}" required>
                @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="block text-sm">Password</label>
                <input name="password" type="password" class="w-full border rounded p-2" required>
                @error('password') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="block text-sm">Confirm Password</label>
                <input name="password_confirmation" type="password" class="w-full border rounded p-2" required>
            </div>
            <div class="flex items-center justify-between">
                <button class="primary-btn">Register</button>
                <a href="{{ route('login') }}" class="text-sm">Already have an account?</a>
            </div>
        </form>
    </div>
@endsection
