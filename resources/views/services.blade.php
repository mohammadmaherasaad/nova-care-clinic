@extends('layouts.guest')
@section('title', 'Medical Services')

@section('content')
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/novacare-logo.svg') }}" alt="NovaCare" class="h-11">
        </a>
        <a href="{{ route('register') }}" class="btn-primary">Book Appointment</a>
    </div>
</nav>

<div class="max-w-7xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Our Medical Services</h1>
        <p class="text-gray-500 max-w-xl mx-auto">Comprehensive healthcare services delivered by experienced specialists</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($services as $service)
        <div class="card hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $service->name }}</h3>
            <p class="text-sm text-blue-600 font-medium mb-2">{{ $service->department }}</p>
            <p class="text-sm text-gray-500 mb-4">{{ $service->description }}</p>
            <div class="flex items-center justify-between">
                <span class="text-lg font-bold text-gray-900">JD {{ number_format($service->price, 0) }}</span>
                <a href="{{ route('register') }}" class="btn-primary text-xs px-3 py-1.5">Book Now</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
