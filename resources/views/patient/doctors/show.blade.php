@extends('layouts.app')
@section('title', $doctor->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('patient.doctors') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Doctors
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Doctor Info --}}
    <div class="lg:col-span-1">
        <div class="card text-center">
            <div class="mx-auto mb-4">
                @if($doctor->avatar_url)
                    <img src="{{ $doctor->avatar_url }}" class="w-24 h-24 rounded-3xl object-cover mx-auto" alt="{{ $doctor->name }}">
                @else
                    <div class="w-24 h-24 bg-blue-100 rounded-3xl flex items-center justify-center mx-auto text-3xl font-bold text-blue-700">
                        {{ strtoupper(substr($doctor->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            <h2 class="text-xl font-bold text-gray-900">{{ $doctor->name }}</h2>
            <p class="text-blue-600 font-medium mt-1">{{ $doctor->doctorProfile?->specialty }}</p>
            <p class="text-gray-400 text-sm">{{ $doctor->doctorProfile?->department }} Department</p>

            <div class="mt-6 space-y-3 text-sm text-left">
                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Experience</span>
                    <span class="font-medium">{{ $doctor->doctorProfile?->experience_years }} years</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-500">Gender</span>
                    <span class="font-medium capitalize">{{ $doctor->gender }}</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-gray-500">Consultation Fee</span>
                    <span class="font-bold text-blue-600">JD {{ $doctor->doctorProfile?->consultation_fee }}</span>
                </div>
            </div>

            <a href="{{ route('patient.appointments.book', $doctor) }}" class="btn-primary w-full justify-center mt-6">
                Book Appointment
            </a>
        </div>

        {{-- Working Hours --}}
        @if($doctor->workingHours->count())
        <div class="card mt-4">
            <h3 class="font-semibold text-gray-900 mb-4">Working Hours</h3>
            <div class="space-y-2">
                @foreach($doctor->workingHours->where('is_available', true) as $wh)
                <div class="flex items-center justify-between text-sm py-1.5">
                    <span class="capitalize text-gray-600">{{ $wh->day_of_week }}</span>
                    <span class="font-medium text-gray-900">
                        {{ \Carbon\Carbon::parse($wh->start_time)->format('h:i A') }}
                        &ndash;
                        {{ \Carbon\Carbon::parse($wh->end_time)->format('h:i A') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- About + Book --}}
    <div class="lg:col-span-2 space-y-6">
        @if($doctor->doctorProfile?->bio)
        <div class="card">
            <h3 class="font-semibold text-gray-900 mb-3">About</h3>
            <p class="text-gray-600 leading-relaxed">{{ $doctor->doctorProfile->bio }}</p>
        </div>
        @endif

        <div class="card">
            <h3 class="font-semibold text-gray-900 mb-2">Ready to book?</h3>
            <p class="text-gray-500 text-sm mb-4">Choose a convenient time and book your appointment instantly.</p>
            <a href="{{ route('patient.appointments.book', $doctor) }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Book Appointment with {{ $doctor->name }}
            </a>
        </div>
    </div>
</div>
@endsection
