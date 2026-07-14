@extends('layouts.app')
@section('title', 'Patients')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Patients</h2>
    <a href="{{ route('receptionist.patients.create') }}" class="btn-primary">+ Register Patient</a>
</div>

<div class="card mb-4">
    <form method="GET" class="flex gap-4">
        <input type="text" name="search" value="{{ request('search') }}" class="form-input flex-1" placeholder="Search by name...">
        <button type="submit" class="btn-primary">Search</button>
        <a href="{{ route('receptionist.patients') }}" class="btn-secondary">Clear</a>
    </form>
</div>

<div class="card p-0">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($patients as $patient)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-xs font-semibold text-green-700">
                                {{ strtoupper(substr($patient->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $patient->name }}</p>
                                <p class="text-xs text-gray-400">{{ $patient->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-gray-500">{{ $patient->phone ?? '—' }}</td>
                    <td class="capitalize text-gray-500">{{ $patient->gender ?? '—' }}</td>
                    <td class="text-xs text-gray-400">{{ $patient->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-10 text-gray-400">No patients found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $patients->withQueryString()->links() }}</div>
</div>
@endsection
