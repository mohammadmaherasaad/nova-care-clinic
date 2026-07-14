@extends('layouts.app')
@section('title', 'Appointments')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Appointments</h2>
    <a href="{{ route('receptionist.appointments.create') }}" class="btn-primary">+ Book Appointment</a>
</div>

<div class="card mb-4">
    <form method="GET" class="flex flex-wrap gap-4">
        <input type="date" name="date" value="{{ request('date', today()->toDateString()) }}" class="form-input w-44">
        <select name="status" class="form-select w-40">
            <option value="">All Status</option>
            @foreach(['confirmed','checked_in','completed','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('receptionist.appointments') }}" class="btn-secondary">Today</a>
    </form>
</div>

<div class="card p-0">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($appointments as $appt)
                <tr>
                    <td class="font-medium text-gray-900">
                        {{ $appt->appointment_date->format('d M') }}<br>
                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</span>
                    </td>
                    <td>
                        <p class="font-medium text-gray-900">{{ $appt->patient->name }}</p>
                        <p class="text-xs text-gray-400">{{ $appt->patient->phone ?? '—' }}</p>
                    </td>
                    <td>
                        <p class="text-gray-900">{{ $appt->doctor->name }}</p>
                        <p class="text-xs text-blue-600">{{ $appt->doctor->doctorProfile?->specialty }}</p>
                    </td>
                    <td>
                        <span class="badge-{{ $colors[$appt->status] ?? 'gray' }} capitalize">{{ str_replace('_',' ',$appt->status) }}</span>
                        @if($appt->status === 'cancelled' && $appt->cancellation_reason)
                            <p class="text-xs text-gray-400 mt-1 max-w-48">{{ $appt->cancellation_reason }}</p>
                        @endif
                    </td>
                    <td>
                        @if(in_array($appt->status, ['confirmed', 'pending_reassignment']))
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('receptionist.appointments.checkin', $appt) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-lg hover:bg-green-200 font-medium">Check In</button>
                            </form>
                            @if(!$appt->reassigned_from_doctor_id)
                            <button onclick="document.getElementById('cancel-{{ $appt->id }}').classList.toggle('hidden')" class="text-xs text-red-500 hover:underline">Cancel</button>
                            @endif
                        </div>
                        <div id="cancel-{{ $appt->id }}" class="hidden mt-2">
                            <form method="POST" action="{{ route('receptionist.appointments.cancel', $appt) }}">
                                @csrf @method('PATCH')
                                <input type="text" name="reason" required placeholder="Cancellation reason..." class="form-input text-xs mb-1">
                                <button type="submit" class="btn-danger text-xs w-full">Confirm Cancel</button>
                            </form>
                        </div>
                        @endif
                        @if($appt->status === 'cancelled' && $appt->cancelledBy?->isDoctor())
                        <a href="{{ route('receptionist.appointments.reassign.show', $appt) }}" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-lg hover:bg-blue-200 font-medium">Reassign</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-10 text-gray-400">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $appointments->withQueryString()->links() }}</div>
</div>
@endsection
