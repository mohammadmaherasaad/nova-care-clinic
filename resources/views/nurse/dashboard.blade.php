@extends('layouts.app')
@section('title', 'Nurse Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}</h2>
    <p class="text-gray-500 text-sm mt-1">Today's clinic overview</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="stat-card">
        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['waiting'] }}</p>
            <p class="text-xs text-gray-500">Waiting Now</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['today'] }}</p>
            <p class="text-xs text-gray-500">Today's Appointments</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_patients'] }}</p>
            <p class="text-xs text-gray-500">Total Patients</p>
        </div>
    </div>
</div>

{{-- Waiting Patients --}}
<div class="card mb-4">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
            <h3 class="font-semibold text-gray-900">Waiting — In Clinic</h3>
            @if($stats['waiting'] > 0)
            <span style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.2rem 0.6rem;background:#fef3c7;color:#d97706;border:1px solid #fde68a;border-radius:2rem;font-size:0.72rem;font-weight:700;">
                <span style="width:0.45rem;height:0.45rem;border-radius:50%;background:#d97706;animation:pulse 1.5s infinite;"></span>
                {{ $stats['waiting'] }} waiting
            </span>
            @endif
        </div>
    </div>

    @if($waitingAppointments->isEmpty())
        <div class="text-center py-8 text-gray-400">
            <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p class="text-sm">No patients waiting right now</p>
        </div>
    @else
        <div class="space-y-2">
            @foreach($waitingAppointments as $apt)
            @php $assessed = $apt->nurseAssessment !== null; @endphp
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.75rem;border-radius:0.875rem;background:{{ $assessed ? '#f0fdf4' : '#fffbeb' }};border:1.5px solid {{ $assessed ? '#86efac' : '#fde68a' }};">

                {{-- Time --}}
                <div style="text-align:center;width:3rem;flex-shrink:0;">
                    <p style="font-size:0.85rem;font-weight:800;color:{{ $assessed ? '#15803d' : '#d97706' }};margin:0;">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i') }}</p>
                    <p style="font-size:0.68rem;color:#9ca3af;margin:0;">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('A') }}</p>
                </div>

                {{-- Patient --}}
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                        <p style="font-size:0.875rem;font-weight:700;color:#111827;margin:0;">{{ $apt->patient->name }}</p>
                        @if($assessed)
                        <span style="padding:0.15rem 0.5rem;background:#dcfce7;color:#15803d;border-radius:2rem;font-size:0.68rem;font-weight:700;">Assessed</span>
                        @else
                        <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.15rem 0.5rem;background:#fef3c7;color:#d97706;border-radius:2rem;font-size:0.68rem;font-weight:700;">
                            <span style="width:0.4rem;height:0.4rem;border-radius:50%;background:#d97706;animation:pulse 1.5s infinite;display:inline-block;"></span>
                            Waiting
                        </span>
                        @endif
                    </div>
                    <p style="font-size:0.75rem;color:#9ca3af;margin:0.1rem 0 0;">Dr. {{ $apt->doctor->name }} · {{ $apt->service?->name ?? 'General' }}</p>
                </div>

                {{-- Action button --}}
                <a href="{{ route('nurse.appointment.assess', $apt) }}"
                   style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.4rem 0.875rem;background:{{ $assessed ? 'linear-gradient(135deg,#15803d,#16a34a)' : 'linear-gradient(135deg,#d97706,#f59e0b)' }};color:white;font-size:0.78rem;font-weight:700;border-radius:0.625rem;text-decoration:none;flex-shrink:0;box-shadow:0 2px 8px -2px {{ $assessed ? 'rgba(21,128,61,0.4)' : 'rgba(217,119,6,0.4)' }};"
                   onmouseover="this.style.opacity='0.88'" onmouseout="this.style.opacity='1'">
                    {{ $assessed ? 'Update' : 'Start' }}
                    <svg style="width:0.8rem;height:0.8rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Today's full schedule --}}
<div class="card">
    <h3 class="font-semibold text-gray-900 mb-4">Today's Schedule</h3>
    @if($todayAppointments->isEmpty())
        <div class="text-center py-8 text-gray-400"><p class="text-sm">No appointments today.</p></div>
    @else
    <div class="table-container">
        <table class="table">
            <thead><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Service</th><th>Status</th></tr></thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($todayAppointments as $apt)
                <tr>
                    <td class="font-medium text-blue-600">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</td>
                    <td>{{ $apt->patient->name }}</td>
                    <td>{{ $apt->doctor->name }}</td>
                    <td class="text-gray-500">{{ $apt->service?->name ?? 'General' }}</td>
                    <td><span class="badge-{{ ['confirmed'=>'blue','checked_in'=>'yellow','completed'=>'green'][$apt->status] ?? 'gray' }} capitalize">{{ str_replace('_',' ',$apt->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<style>@keyframes pulse{0%,100%{opacity:1}50%{opacity:0.3}}</style>
@endsection
