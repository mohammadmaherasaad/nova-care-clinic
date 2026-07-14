@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Admin Dashboard</h2>
    <p class="text-gray-500 text-sm mt-1">Clinic operations overview</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    <div class="stat-card">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_patients'] }}</p>
            <p class="text-xs text-gray-500">Total Patients</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_doctors'] }}</p>
            <p class="text-xs text-gray-500">Doctors</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['today_appointments'] }}</p>
            <p class="text-xs text-gray-500">Today's Appointments</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-gray-900">Recent Appointments</h3>
            <a href="{{ route('admin.appointments') }}" class="text-sm text-blue-600 hover:underline">View all</a>
        </div>
        <div class="space-y-3">
            @foreach($recentAppointments as $apt)
            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $apt->patient->name }}</p>
                    <p class="text-xs text-gray-400">{{ $apt->doctor->name }} · {{ $apt->appointment_date->format('d M') }}</p>
                </div>
                @php $colors = ['confirmed'=>'blue','completed'=>'green','cancelled'=>'red'] @endphp
                <span class="badge-{{ $colors[$apt->status] ?? 'gray' }} capitalize">{{ $apt->status }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-gray-900">New Patients</h3>
            <a href="{{ route('admin.users') }}?role=patient" class="text-sm text-blue-600 hover:underline">View all</a>
        </div>
        <div class="space-y-3">
            @foreach($recentUsers as $user)
            <div class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-xs font-semibold text-blue-700">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                    <p class="text-xs text-gray-400">Joined {{ $user->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
