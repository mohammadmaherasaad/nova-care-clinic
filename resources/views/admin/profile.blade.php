@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Dashboard
    </a>
    <h2 class="text-2xl font-bold text-gray-900 mb-6">My Profile</h2>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Profile Photo --}}
    <div class="card mb-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Profile Photo</h3>
        <div class="flex items-center gap-6">
            <div class="flex-shrink-0">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" class="w-24 h-24 rounded-2xl object-cover" alt="{{ $user->name }}">
                @else
                    <div class="w-24 h-24 bg-orange-100 rounded-2xl flex items-center justify-center text-3xl font-bold text-orange-700">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            <div class="flex-1">
                <form method="POST" action="{{ route('profile.photo.upload') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo" accept="image/*" class="hidden" onchange="this.closest('form').submit()">
                    <button type="button" onclick="this.closest('form').querySelector('input[type=file]').click()"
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

    {{-- Edit Form --}}
    <div class="card mb-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-5">Personal Information</h3>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="07XXXXXXXX">
                </div>
                <div>
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">— Select —</option>
                        <option value="male"   {{ old('gender', $user->gender) === 'male'   ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" class="form-input">
                </div>
                <div class="col-span-2">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}" class="form-input" placeholder="City, Street...">
                </div>
            </div>

            {{-- Role (read-only) --}}
            <div>
                <label class="form-label">Role</label>
                <div class="flex items-center h-10 px-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-orange-100 text-orange-700">Admin</span>
                </div>
            </div>

            <div class="pt-2 border-t border-gray-100 flex gap-3">
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>

    @include('partials.change-password')
</div>
@endsection
