@extends('layouts.app')
@section('title', 'Register Patient')

@section('content')
<div class="mb-6">
    <a href="{{ route('receptionist.patients') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Patients
    </a>
</div>

<div class="max-w-xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Register New Patient</h2>
    <div class="card">
        <form method="POST" action="{{ route('receptionist.patients.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="form-label">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="07X XXXX XXX">
                </div>
                <div>
                    <label class="form-label">Gender <span class="text-red-500">*</span></label>
                    <select name="gender" required class="form-select">
                        <option value="">Select...</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Date of Birth <span class="text-red-500">*</span></label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required class="form-input">
                </div>
            </div>
            <p class="text-xs text-gray-400 bg-gray-50 rounded-lg p-3">Default password will be set to <strong>password</strong>. Patient can change it after login.</p>
            <div class="pt-4 border-t border-gray-100 flex gap-3">
                <button type="submit" class="btn-primary">Register Patient</button>
                <a href="{{ route('receptionist.patients') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
