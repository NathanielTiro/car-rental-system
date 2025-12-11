@extends('layouts.app')
@section('title','Login')

@section('content')
<div class="flex items-center justify-center min-h-[70vh] bg-gray-100">
    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6 text-center">Car Rental — Login</h2>

        <!-- Show generic invalid credentials error -->
        @if ($errors->has('invalid'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ $errors->first('invalid') }}
            </div>
        @endif

        <!-- Show validation errors (email/password field-specific) -->
        @if ($errors->any() && !$errors->has('invalid'))
            <div class="bg-red-50 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email -->
            <label class="block">
                <span class="text-sm font-medium">Email</span>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                    class="mt-1 block w-full border rounded p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                />
            </label>

            <!-- Password -->
            <label class="block">
                <span class="text-sm font-medium">Password</span>
                <input 
                    type="password" 
                    name="password" 
                    required
                    class="mt-1 block w-full border rounded p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                />
            </label>

            <!-- Remember + Forgot -->
            <div class="flex items-center justify-between">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="mr-2" />
                    <span class="text-sm">Remember me</span>
                </label>

                <!-- FIXED: Forgot Password clickable -->
                <a 
                    href="{{ route('password.request') }}" 
                    class="text-sm text-blue-600 hover:underline"
                >
                    Forgot password?
                </a>
            </div>

            <!-- Login Button -->
            <button 
                type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded p-3 font-semibold">
                Login
            </button>

            <!-- Register -->
            <p class="text-center text-sm mt-2">
                No account? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
            </p>
        </form>
    </div>
</div>
@endsection
