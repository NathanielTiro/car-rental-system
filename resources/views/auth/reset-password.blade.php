@extends('layouts.app')
@section('title','Reset Password')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white p-8 rounded shadow">
        <h2 class="text-xl font-bold mb-4 text-center">Reset Password</h2>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label class="block">
                <span class="text-sm font-medium">Email</span>
                <input type="email" name="email" required
                    class="mt-1 w-full border rounded p-3"
                    value="{{ old('email') }}">
            </label>

            <label class="block">
                <span class="text-sm font-medium">New Password</span>
                <input type="password" name="password" required
                    class="mt-1 w-full border rounded p-3">
            </label>

            <label class="block">
                <span class="text-sm font-medium">Confirm Password</span>
                <input type="password" name="password_confirmation" required
                    class="mt-1 w-full border rounded p-3">
            </label>

            <button class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
