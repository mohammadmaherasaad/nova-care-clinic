@extends('layouts.app')
@section('title', 'Find a Doctor')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Find a Doctor</h2>
    <p class="text-gray-500 text-sm mt-1">Browse our specialists and book your appointment</p>
</div>

{{-- Filters --}}
<div class="card mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-48">
            <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Search by name...">
        </div>
        <div class="w-48">
            <select name="specialty" class="form-select">
                <option value="">All Specialties</option>
                @foreach($specialties as $specialty)
                    <option value="{{ $specialty }}" {{ request('specialty') === $specialty ? 'selected' : '' }}>{{ $specialty }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-36">
            <select name="gender" class="form-select">
                <option value="">Any Gender</option>
                <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Search</button>
        <a href="{{ route('patient.doctors') }}" class="btn-secondary">Clear</a>
    </form>
</div>

@if($doctors->isEmpty())
    <div class="card text-center py-12">
        <p class="text-gray-500">No doctors found matching your criteria.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($doctors as $doctor)
        <div class="card hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 flex-shrink-0">
                    @if($doctor->avatar_url)
                        <img src="{{ $doctor->avatar_url }}" class="w-14 h-14 rounded-2xl object-cover" alt="{{ $doctor->name }}">
                    @else
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center font-bold text-blue-700 text-lg">
                            {{ strtoupper(substr($doctor->name, 0, 2)) }}
                        </div>
                    @endif
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $doctor->name }}</h3>
                    <p class="text-blue-600 text-sm font-medium">{{ $doctor->doctorProfile?->specialty }}</p>
                    <p class="text-gray-400 text-xs">{{ ucfirst($doctor->gender ?? '') }}</p>
                </div>
            </div>
            <div class="space-y-2 text-sm text-gray-600 mb-4">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $doctor->doctorProfile?->experience_years }} years experience</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>JD {{ $doctor->doctorProfile?->consultation_fee }} / visit</span>
                </div>
            </div>
            @if($doctor->doctorProfile?->bio)
                <p class="text-xs text-gray-500 mb-4 line-clamp-2">{{ $doctor->doctorProfile->bio }}</p>
            @endif
            <div class="flex gap-2">
                <a href="{{ route('patient.doctors.show', $doctor) }}" class="btn-secondary flex-1 justify-center text-xs">View Profile</a>
                <a href="{{ route('patient.appointments.book', $doctor) }}" class="btn-primary flex-1 justify-center text-xs">Book Now</a>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
