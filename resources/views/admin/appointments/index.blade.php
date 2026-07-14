@extends('layouts.app')
@section('title', 'Appointments Management')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Appointments Management</h2>
</div>

<div class="card mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="w-36">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                @foreach(['confirmed','completed','cancelled','checked_in'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <input type="date" name="date" value="{{ request('date') }}" class="form-input w-44">
        </div>
        <div class="w-44">
            <select name="doctor_id" class="form-select">
                <option value="">All Doctors</option>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('admin.appointments') }}" class="btn-secondary">Clear</a>
    </form>
</div>

<div class="card p-0">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date & Time</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($appointments as $apt)
                <tr>
                    <td class="text-gray-400 text-xs">{{ $apt->id }}</td>
                    <td>
                        <p class="font-medium text-gray-900">{{ $apt->patient->name }}</p>
                        <p class="text-xs text-gray-400">{{ $apt->patient->phone ?? '' }}</p>
                    </td>
                    <td>
                        <p class="font-medium text-gray-900">{{ $apt->doctor->name }}</p>
                        <p class="text-xs text-gray-400">{{ $apt->doctor->doctorProfile?->specialty }}</p>
                    </td>
                    <td>
                        <p class="font-medium">{{ $apt->appointment_date->format('d M Y') }}</p>
                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</p>
                    </td>
                    <td class="text-gray-500 text-sm">{{ $apt->service?->name ?? 'General' }}</td>
                    <td>
                        <span class="badge-{{ $colors[$apt->status] ?? 'gray' }} capitalize">{{ str_replace('_',' ',$apt->status) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.appointments.show', $apt) }}" class="text-blue-600 hover:underline text-sm">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-10 text-gray-400">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $appointments->withQueryString()->links() }}</div>
</div>
@endsection
