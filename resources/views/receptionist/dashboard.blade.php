@extends('layouts.app')
@section('title', 'Receptionist Dashboard')

@section('content')

{{-- Stats: 4 cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card text-center">
        <p class="text-3xl font-bold text-gray-900">{{ $stats['today_active'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Today's Appointments</p>
    </div>
    <div class="card text-center">
        <p class="text-3xl font-bold text-blue-500">{{ $stats['today_confirmed'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Confirmed</p>
    </div>
    <div class="card text-center">
        <p class="text-3xl font-bold text-green-500">{{ $stats['today_checkedin'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Checked In</p>
    </div>
    <div class="card text-center">
        <p class="text-3xl font-bold text-purple-500">{{ $stats['upcoming'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Upcoming</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Today's Schedule --}}
    <div x-data="{ tab: 'active' }">
        <div class="card p-0 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Today's Schedule — {{ now()->format('d M Y') }}</h3>
                <div class="flex gap-1">
                    <button @click="tab = 'active'"
                            :class="tab === 'active' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            class="px-4 py-1.5 rounded-lg text-xs font-medium transition-colors">
                        Active
                    </button>
                    <button @click="tab = 'cancelled'"
                            :class="tab === 'cancelled' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            class="px-4 py-1.5 rounded-lg text-xs font-medium transition-colors">
                        Cancelled
                    </button>
                </div>
            </div>

            @php
                $active    = $todayAppointments->whereNotIn('status', ['cancelled']);
                $cancelled = $todayAppointments->where('status', 'cancelled');
            @endphp

            {{-- Active tab --}}
            <div x-show="tab === 'active'">
                @if($active->isEmpty())
                    <div class="text-center py-10 text-gray-400 text-sm">No active appointments today.</div>
                @else
                <div class="mt-2">
                    @foreach($active as $appt)
                    @php $colors = ['confirmed'=>'blue','checked_in'=>'green','completed'=>'gray']; @endphp
                    <div class="border-b border-gray-100 last:border-0">
                        <div class="flex items-center gap-4 px-6 py-3">
                            <div class="text-center w-16 flex-shrink-0">
                                <p class="text-sm font-bold text-gray-900">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i') }}</p>
                                <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('A') }}</p>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 truncate">{{ $appt->patient->name }}</p>
                                <p class="text-xs text-gray-500">{{ $appt->doctor->name }} — {{ $appt->doctor->doctorProfile?->specialty }}</p>
                            </div>
                            <span class="badge-{{ $colors[$appt->status] ?? 'gray' }} capitalize text-xs">{{ str_replace('_', ' ', $appt->status) }}</span>
                            @if($appt->status === 'confirmed')
                            <form method="POST" action="{{ route('receptionist.appointments.checkin', $appt) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-lg hover:bg-green-200 font-medium">Check In</button>
                            </form>
                            <button onclick="document.getElementById('dash-cancel-{{ $appt->id }}').classList.toggle('hidden')"
                                    class="text-xs text-red-500 hover:text-red-700 px-2 py-1 rounded-lg hover:bg-red-50 font-medium transition-colors">
                                Cancel
                            </button>
                            @endif
                        </div>
                        {{-- Cancel form (hidden by default) --}}
                        @if($appt->status === 'confirmed')
                        <div id="dash-cancel-{{ $appt->id }}" class="hidden px-6 pb-3">
                            <form method="POST" action="{{ route('receptionist.appointments.cancel', $appt) }}" class="flex gap-2">
                                @csrf @method('PATCH')
                                <input type="text" name="reason" required placeholder="Reason for cancellation (e.g. patient no-show, late, etc.)..."
                                       class="form-input text-xs flex-1">
                                <button type="submit" class="text-xs bg-red-500 text-white px-3 py-1.5 rounded-lg hover:bg-red-600 font-medium flex-shrink-0">
                                    Confirm
                                </button>
                                <button type="button"
                                        onclick="document.getElementById('dash-cancel-{{ $appt->id }}').classList.add('hidden')"
                                        class="text-xs text-gray-500 px-3 py-1.5 rounded-lg hover:bg-gray-100 font-medium flex-shrink-0">
                                    Back
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Cancelled tab --}}
            <div x-show="tab === 'cancelled'">
                @if($cancelled->isEmpty())
                    <div class="text-center py-10 text-gray-400 text-sm">No cancelled appointments today.</div>
                @else
                <div class="divide-y divide-gray-100 mt-2">
                    @foreach($cancelled as $appt)
                    <div class="flex items-center gap-4 px-6 py-3 opacity-70">
                        <div class="text-center w-16 flex-shrink-0">
                            <p class="text-sm font-bold text-gray-500">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i') }}</p>
                            <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('A') }}</p>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-600 truncate line-through">{{ $appt->patient->name }}</p>
                            <p class="text-xs text-gray-400">{{ $appt->doctor->name }} — {{ $appt->doctor->doctorProfile?->specialty }}</p>
                        </div>
                        <span class="badge-red text-xs">Cancelled</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Upcoming Appointments + Quick Actions --}}
    <div class="flex flex-col gap-4">
        <div class="card p-0 overflow-hidden flex-1">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">Upcoming Appointments</h3>
                <span class="text-xs text-gray-400">{{ $upcomingAppointments->count() }} total</span>
            </div>
            @if($upcomingAppointments->isEmpty())
                <div class="text-center py-10 text-gray-400 text-sm">No upcoming appointments.</div>
            @else
            <div class="divide-y divide-gray-100 overflow-y-auto" style="max-height:420px;">
                @foreach($upcomingAppointments as $appt)
                <div class="flex items-center gap-4 px-6 py-3">
                    <div class="text-center w-16 flex-shrink-0">
                        <p class="text-sm font-bold text-gray-900">{{ $appt->appointment_date->format('d M') }}</p>
                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</p>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-900 text-sm truncate">{{ $appt->patient->name }}</p>
                        <p class="text-xs text-blue-600">{{ $appt->doctor->name }}</p>
                        <p class="text-xs text-gray-400">{{ $appt->doctor->doctorProfile?->specialty }}</p>
                    </div>
                    <span class="badge-{{ $appt->status === 'confirmed' ? 'blue' : 'yellow' }} text-xs capitalize">{{ $appt->status }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Quick Actions --}}
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('receptionist.appointments.create') }}" class="card text-center py-4 hover:shadow-md transition-shadow cursor-pointer">
                <svg class="w-6 h-6 mx-auto text-blue-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <p class="text-xs font-medium text-gray-700">New Appointment</p>
            </a>
            <a href="{{ route('receptionist.patients.create') }}" class="card text-center py-4 hover:shadow-md transition-shadow cursor-pointer">
                <svg class="w-6 h-6 mx-auto text-green-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <p class="text-xs font-medium text-gray-700">Register Patient</p>
            </a>
        </div>
    </div>

</div>
@endsection
