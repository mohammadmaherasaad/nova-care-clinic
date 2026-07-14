@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('receptionist.dashboard') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-4">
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
                    <div class="w-24 h-24 bg-teal-100 rounded-2xl flex items-center justify-center text-3xl font-bold text-teal-700">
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

    {{-- Personal Info --}}
    <div class="card">
        <form id="profileForm" method="POST" action="{{ route('receptionist.profile.update') }}">
            @csrf @method('PUT')
            <input type="hidden" name="name" value="{{ $user->name }}">

            <div class="space-y-0 text-sm">
                <div class="flex justify-between py-3 border-b border-gray-100">
                    <span class="text-gray-500">Full Name</span>
                    <span class="font-medium text-gray-900">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between py-3 border-b border-gray-100">
                    <span class="text-gray-500">Email</span>
                    <span class="font-medium text-gray-900">{{ $user->email }}</span>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <span class="text-gray-500">Phone</span>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="form-input w-48 text-sm text-right" placeholder="07X XXXX XXX">
                </div>
                <div class="flex justify-between py-3">
                    <span class="text-gray-500">Role</span>
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-teal-100 text-teal-700">Receptionist</span>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 mt-2 flex items-center flex-wrap gap-3">
                <button type="submit" class="btn-primary">Save Changes</button>
                @include('partials.change-password')
            </div>
        </form>
    </div>
</div>
@endsection
