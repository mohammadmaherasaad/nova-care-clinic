@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('management.dashboard') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-4">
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
                    <div class="w-24 h-24 bg-purple-100 rounded-2xl flex items-center justify-center text-3xl font-bold text-purple-700">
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
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Personal Information</h3>

        @if(session('success'))
            <div class="mb-4 flex items-center gap-2 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-3 text-sm mb-5">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Full Name</span>
                <span class="font-medium text-gray-900">{{ $user->name }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Email</span>
                <span class="font-medium text-gray-900">{{ $user->email }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500">Role</span>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-purple-100 text-purple-700">Management</span>
            </div>
        </div>

        {{-- Editable Phone --}}
        <form method="POST" action="{{ route('management.profile.update') }}" class="flex items-end gap-3 pt-4 border-t border-gray-100">
            @csrf @method('PUT')
            <div class="flex-1">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="form-input @error('phone') border-red-400 @enderror"
                       placeholder="07XXXXXXXX">
                @error('phone')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            {{-- Pass unchanged name to satisfy validation --}}
            <input type="hidden" name="name" value="{{ $user->name }}">
            <button type="submit" class="btn-primary flex-shrink-0">Save</button>
        </form>
    </div>

    @include('partials.change-password')
</div>
@endsection
