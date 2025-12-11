@extends('layouts.app')
@section('title','Register')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6 text-center">Create Account</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <label class="block">
                <span class="text-sm font-medium">Name</span>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="mt-1 block w-full border rounded p-3 focus:outline-none focus:ring-2 focus:ring-green-400" />
            </label>

            <label class="block">
                <span class="text-sm font-medium">Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="mt-1 block w-full border rounded p-3 focus:outline-none focus:ring-2 focus:ring-green-400" />
            </label>

            <label class="block">
                <span class="text-sm font-medium">Password</span>
                <input type="password" name="password" required
                    class="mt-1 block w-full border rounded p-3 focus:outline-none focus:ring-2 focus:ring-green-400" />
            </label>

            <label class="block">
                <span class="text-sm font-medium">Confirm Password</span>
                <input type="password" name="password_confirmation" required
                    class="mt-1 block w-full border rounded p-3 focus:outline-none focus:ring-2 focus:ring-green-400" />
            </label>

            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white rounded p-3 font-semibold">
                Register
            </button>

            <p class="text-center text-sm">
                Already registered? <a href="{{ route('login') }}" class="text-blue-600">Login</a>
            </p>
        </form>
    </div>
</div>
@endsection
