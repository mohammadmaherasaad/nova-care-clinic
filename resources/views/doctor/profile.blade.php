@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('doctor.dashboard') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Dashboard
    </a>
    <h2 class="text-2xl font-bold text-gray-900 mb-6">My Profile</h2>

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

    {{-- Editable Info --}}
    <div class="card mb-6">
        <form id="profileForm" method="POST" action="{{ route('doctor.profile.update') }}" class="space-y-6">
            @csrf @method('PUT')

            <div>
                <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Personal Information</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input">
                    </div>
                    <div class="col-span-2">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" rows="3" class="form-input resize-none" placeholder="Your professional biography...">{{ old('bio', $user->doctorProfile?->bio) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center flex-wrap gap-3">
                <button type="submit" class="btn-primary">Save Changes</button>
                @include('partials.change-password')
            </div>
        </form>
    </div>

    {{-- Read-only Professional Info --}}
    <div class="card">
        <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Professional Information</h4>
        <p class="text-xs text-gray-400 mb-4">هذه المعلومات تُدار من قِبل الإدارة ولا يمكن تعديلها.</p>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Specialty</label>
                <div class="form-input bg-gray-50 text-gray-600 cursor-not-allowed">{{ $user->doctorProfile?->specialty ?? '—' }}</div>
            </div>
            <div>
                <label class="form-label">Consultation Fee (JD)</label>
                <div class="form-input bg-gray-50 text-gray-600 cursor-not-allowed">{{ $user->doctorProfile?->consultation_fee ? number_format($user->doctorProfile->consultation_fee, 2) : '—' }}</div>
            </div>
            
            <div>
                <label class="form-label">Experience (years)</label>
                <div class="form-input bg-gray-50 text-gray-600 cursor-not-allowed">{{ $user->doctorProfile?->experience_years ?? '—' }}</div>
            </div>
            
        </div>

        <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mt-6 mb-4">Working Hours</h4>
        <div class="space-y-2">
            @foreach(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day)
            @php $wh = $user->workingHours->firstWhere('day_of_week', $day); @endphp
            <div class="flex items-center gap-4">
                <span class="w-24 text-sm text-gray-600 capitalize">{{ $day }}</span>
                @if($wh)
                    <span class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($wh->start_time)->format('h:i A') }} — {{ \Carbon\Carbon::parse($wh->end_time)->format('h:i A') }}</span>
                    <span class="text-xs text-green-600 font-medium">Active</span>
                @else
                    <span class="text-sm text-gray-400">Day off</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
