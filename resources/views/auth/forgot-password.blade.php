@extends('layouts.app')
@section('title','Forgot Password')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white p-8 rounded shadow">
        <h2 class="text-xl font-bold mb-4 text-center">Forgot Password</h2>

        @if (session('status'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <label class="block">
                <span class="text-sm font-medium">Email</span>
                <input type="email" name="email" required
                    class="mt-1 w-full border rounded p-3"
                    value="{{ old('email') }}">
            </label>

            @error('email')
                <div class="text-red-600 text-sm">{{ $message }}</div>
            @enderror

            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white p-3 rounded">
                Send Password Reset Link
            </button>

            <p class="text-center text-sm mt-2">
                <a href="{{ route('login') }}" class="text-blue-600">Back to Login</a>
            </p>
        </form>
    </div>
</div>
@endsection
