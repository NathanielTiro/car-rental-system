@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded shadow">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Logout</button>
        </form>
    </div>

    <p class="mt-4 text-gray-700">This is your dashboard. Add your car rental features here.</p>
</div>
@endsection
