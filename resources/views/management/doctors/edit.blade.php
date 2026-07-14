@extends('layouts.app')
@section('title', 'Edit Doctor Schedule')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('management.doctors.index') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Doctors
    </a>

    <div class="flex items-center gap-4 mb-6">
        @if($doctor->avatar_url)
            <img src="{{ $doctor->avatar_url }}" class="w-14 h-14 rounded-2xl object-cover" alt="{{ $doctor->name }}">
        @else
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-xl font-bold text-blue-700">
                {{ strtoupper(substr($doctor->name, 0, 2)) }}
            </div>
        @endif
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $doctor->name }}</h2>
            <p class="text-sm text-gray-500">{{ $doctor->doctorProfile?->specialty ?? 'No specialty' }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
        {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('management.doctors.update', $doctor) }}" class="space-y-6">
        @csrf @method('PUT')

        {{-- Consultation Fee --}}
        <div class="card">
            <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Consultation Fee</h4>
            <div class="max-w-xs">
                <label class="form-label">Fee (JD)</label>
                <input type="number" name="consultation_fee"
                       value="{{ old('consultation_fee', $doctor->doctorProfile?->consultation_fee) }}"
                       class="form-input" min="0" step="0.5" placeholder="0.00">
                @error('consultation_fee')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Working Hours --}}
        <div class="card">
            <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Working Hours</h4>
            <div class="space-y-3">
                @foreach(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day)
                @php $wh = $doctor->workingHours->firstWhere('day_of_week', $day); @endphp
                <div class="flex items-center gap-4">
                    <span class="w-24 text-sm text-gray-600 capitalize">{{ $day }}</span>
                    <input type="time" name="working_hours[{{ $day }}][start]"
                           value="{{ old('working_hours.'.$day.'.start', $wh?->start_time ? \Carbon\Carbon::parse($wh->start_time)->format('H:i') : '') }}" class="form-input w-36">
                    <span class="text-gray-400 text-sm">to</span>
                    <input type="time" name="working_hours[{{ $day }}][end]"
                           value="{{ old('working_hours.'.$day.'.end', $wh?->end_time ? \Carbon\Carbon::parse($wh->end_time)->format('H:i') : '') }}" class="form-input w-36">
                    @if($wh)
                        <span class="text-xs text-green-600 font-medium">Active</span>
                    @endif
                </div>
                @endforeach
                <p class="text-xs text-gray-400 mt-2">Leave both fields empty to mark a day off.</p>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="{{ route('management.doctors.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
