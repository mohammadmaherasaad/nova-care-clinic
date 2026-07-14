@extends('layouts.app')
@section('title', 'Edit User')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Users
    </a>
</div>

<div class="max-w-2xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit User: {{ $user->name }}</h2>

    <div class="card">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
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
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input">
                </div>
            </div>

            @if($user->isDoctor())
            <div>
                <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Doctor Profile</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="form-label">Specialty</label><input type="text" name="specialty" value="{{ old('specialty', $user->doctorProfile?->specialty) }}" class="form-input"></div>
                    <div><label class="form-label">Department</label><input type="text" name="department" value="{{ old('department', $user->doctorProfile?->department) }}" class="form-input"></div>
                    <div><label class="form-label">Experience (years)</label><input type="number" name="experience_years" value="{{ old('experience_years', $user->doctorProfile?->experience_years) }}" class="form-input" min="0"></div>
                </div>
                <p class="text-xs text-gray-400 mt-3">Consultation Fee and Working Hours are managed by the Manager.</p>
            </div>
            @endif

            @if($user->isNurse())
            <div>
                <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Nurse Permissions</h4>
                <div class="space-y-3">
                    <div><label class="form-label">Department</label><input type="text" name="department" value="{{ old('department', $user->nurseProfile?->department) }}" class="form-input"></div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="can_view_records" value="1" {{ $user->nurseProfile?->can_view_records ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-blue-600">
                        <span class="text-sm text-gray-700">Can View Medical Records</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="can_update_records" value="1" {{ $user->nurseProfile?->can_update_records ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-blue-600">
                        <span class="text-sm text-gray-700">Can Update Medical Records</span>
                    </label>
                </div>
            </div>
            @endif

            <div class="pt-4 border-t border-gray-100 flex gap-3">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.users') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    {{-- Reset Password --}}
    @if($user->force_password_change)
    <div class="card mt-6 border border-orange-200 bg-orange-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-orange-200 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-orange-800">Password Reset Pending</p>
                <p class="text-sm text-orange-600 mt-0.5">This user has not set a new password yet. They can log in with email only.</p>
            </div>
            <span class="ml-auto text-xs bg-orange-200 text-orange-700 px-3 py-1 rounded-full font-semibold flex-shrink-0">
                Pending
            </span>
        </div>
    </div>
    @else
    <div class="card mt-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-1">Reset Password</h3>
        <p class="text-xs text-gray-400 mb-4">User will log in with email only, then be asked to set a new password.</p>

        @if(session('success') && str_contains(session('success'), 'reset'))
            <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.reset-password', $user) }}"
              onsubmit="return confirm('Reset password for {{ addslashes($user->name) }}?')">
            @csrf @method('PATCH')
            <button type="submit" class="btn-danger">Reset Password</button>
        </form>
    </div>
    @endif
</div>
@endsection
