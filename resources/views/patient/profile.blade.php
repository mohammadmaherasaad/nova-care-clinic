@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('patient.appointments') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Appointments
        </a>
        <h2 class="text-2xl font-bold text-gray-900">My Profile</h2>
        <p class="text-gray-500 text-sm mt-1">Update your personal information and medical details</p>
    </div>

    {{-- Profile Photo --}}
    <div class="card mb-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Profile Photo</h3>
        <div class="flex items-center gap-6">
            <div class="flex-shrink-0">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" class="w-24 h-24 rounded-2xl object-cover" alt="{{ $user->name }}">
                @else
                    <div class="w-24 h-24 bg-blue-100 rounded-2xl flex items-center justify-center text-3xl font-bold text-blue-700">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            <div class="flex-1">
                <form method="POST" action="{{ route('profile.photo.upload') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo" accept="image/*" class="hidden"
                           onchange="this.closest('form').submit()">
                    <button type="button"
                            onclick="this.closest('form').querySelector('input[type=file]').click()"
                            class="btn-primary text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Choose Photo
                    </button>
                    <p class="text-xs text-gray-400 mt-2">اضغط الزر واختر صورة من جهازك — ترفع تلقائياً.</p>
                </form>
                @if($user->profile_photo)
                <form method="POST" action="{{ route('profile.photo.destroy') }}" class="mt-2">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-red-600 hover:underline"
                            onclick="return confirm('Remove profile photo?')">Remove photo</button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center gap-4 mb-8 pb-6 border-b border-gray-100">
            @if($user->avatar_url)
                <img src="{{ $user->avatar_url }}" class="w-16 h-16 rounded-2xl object-cover" alt="{{ $user->name }}">
            @else
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-2xl font-bold text-blue-700">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <div>
                <h3 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h3>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                <span class="badge-green mt-1">Patient</span>
            </div>
        </div>

        <form id="profileForm" method="POST" action="{{ route('patient.profile.update') }}" class="space-y-6">
            @csrf @method('PUT')

            <div>
                <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Personal Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="07X XXXX XXX">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}" class="form-input" placeholder="Your address">
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Medical Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Allergies</label>
                        <input type="text" name="allergies" value="{{ old('allergies', $user->patientProfile?->allergies) }}" class="form-input" placeholder="e.g. Penicillin, Peanuts">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Chronic Diseases</label>
                        <input type="text" name="chronic_diseases" value="{{ old('chronic_diseases', $user->patientProfile?->chronic_diseases) }}" class="form-input" placeholder="e.g. Diabetes, Hypertension">
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Emergency Contact</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Contact Name</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $user->patientProfile?->emergency_contact_name) }}" class="form-input" placeholder="Full name">
                    </div>
                    <div>
                        <label class="form-label">Contact Phone</label>
                        <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $user->patientProfile?->emergency_contact_phone) }}" class="form-input" placeholder="07X XXXX XXX">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center flex-wrap gap-3">
                <button type="submit" class="btn-primary">Save Changes</button>
                @include('partials.change-password')
            </div>
        </form>
    </div>
</div>
@endsection
