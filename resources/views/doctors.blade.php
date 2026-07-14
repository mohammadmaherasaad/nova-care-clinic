@extends('layouts.guest')
@section('title', 'Our Doctors')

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
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Our Doctors</h1>
        <p class="text-gray-500">Experienced specialists dedicated to your health</p>
    </div>

    @if($specialties->count())
    <div class="flex flex-wrap gap-2 justify-center mb-8">
        <a href="{{ route('doctors') }}" class="px-4 py-1.5 rounded-full text-sm font-medium {{ !request('specialty') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition-colors">All</a>
        @foreach($specialties as $specialty)
        <a href="{{ route('doctors') }}?specialty={{ urlencode($specialty) }}" class="px-4 py-1.5 rounded-full text-sm font-medium {{ request('specialty') === $specialty ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} transition-colors">{{ $specialty }}</a>
        @endforeach
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($doctors as $doctor)
        <div class="card text-center hover:shadow-md transition-shadow">
            <div class="mx-auto mb-4 w-20 h-20">
                @if($doctor->avatar_url)
                    <img src="{{ $doctor->avatar_url }}" class="w-20 h-20 rounded-full object-cover mx-auto" alt="{{ $doctor->name }}">
                @else
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto text-2xl font-bold text-blue-700">
                        {{ strtoupper(substr($doctor->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            <h3 class="text-lg font-semibold text-gray-900">{{ $doctor->name }}</h3>
            <p class="text-blue-600 font-medium text-sm mt-1">{{ $doctor->doctorProfile?->specialty }}</p>
            <p class="text-gray-400 text-sm mt-1">{{ $doctor->doctorProfile?->experience_years }} years experience</p>
            <p class="text-sm text-gray-500 mt-3 mb-4">{{ Str::limit($doctor->doctorProfile?->bio, 80) }}</p>
            <div class="flex items-center justify-between px-4 py-3 bg-gray-50 rounded-xl mb-4">
                <span class="text-sm text-gray-500">Fee</span>
                <span class="font-bold text-gray-900">JD {{ $doctor->doctorProfile?->consultation_fee }}</span>
            </div>
            <a href="{{ route('register') }}" class="btn-primary w-full justify-center">Book Appointment</a>
        </div>
        @endforeach
    </div>
</div>
@endsection
