@extends('layouts.app')
@section('title', 'Add User')

@php
$departments = [
    'Cardiology',
    'Dermatology',
    'Emergency Medicine',
    'Endocrinology',
    'ENT (Ear, Nose & Throat)',
    'Gastroenterology',
    'General Practice',
    'General Surgery',
    'Internal Medicine',
    'Nephrology',
    'Neurology',
    'Obstetrics & Gynecology',
    'Oncology',
    'Ophthalmology',
    'Orthopedics',
    'Pediatrics',
    'Psychiatry',
    'Pulmonology',
    'Radiology',
    'Urology',
];
@endphp

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Users
    </a>
</div>

<div class="max-w-2xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Add New User</h2>

    <div class="card">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
            @csrf

            @if($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="07XXXXXXXX">
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input type="password" name="password" required class="form-input" placeholder="Min. 8 characters">
                </div>
                <div>
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">— Select —</option>
                        <option value="male"   {{ old('gender') === 'male'   ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Role</label>
                    <select name="role" id="role" required class="form-select">
                        <option value="">— Select Role —</option>
                        @foreach(['doctor','nurse','admin','management','receptionist'] as $r)
                            <option value="{{ $r }}" {{ old('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Doctor fields --}}
            <div id="doctor-fields" class="{{ old('role') === 'doctor' ? '' : 'hidden' }} space-y-4 pt-2 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Doctor Details</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Specialty <span class="text-red-500">*</span></label>
                        <select name="specialty" class="form-select">
                            <option value="">— Select Specialty —</option>
                            @foreach($departments as $dep)
                                <option value="{{ $dep }}" {{ old('specialty') === $dep ? 'selected' : '' }}>{{ $dep }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Department</label>
                        <select name="department" id="dept-doctor" class="form-select">
                            <option value="">— Select Department —</option>
                            @foreach($departments as $dep)
                                <option value="{{ $dep }}" {{ old('department') === $dep ? 'selected' : '' }}>{{ $dep }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Nurse fields --}}
            <div id="nurse-fields" class="{{ old('role') === 'nurse' ? '' : 'hidden' }} space-y-4 pt-2 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Nurse Details</p>
                <div>
                    <label class="form-label">Department</label>
                    <select name="department" id="dept-nurse" class="form-select">
                        <option value="">— Select Department —</option>
                        @foreach($departments as $dep)
                            <option value="{{ $dep }}" {{ old('department') === $dep ? 'selected' : '' }}>{{ $dep }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex gap-3">
                <button type="submit" class="btn-primary">Create User</button>
                <a href="{{ route('admin.users') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleRoleFields(role) {
        const doctorDiv = document.getElementById('doctor-fields');
        const nurseDiv  = document.getElementById('nurse-fields');

        const isDoctor = role === 'doctor';
        const isNurse  = role === 'nurse';

        doctorDiv.classList.toggle('hidden', !isDoctor);
        nurseDiv.classList.toggle('hidden', !isNurse);

        // disable hidden inputs so they don't submit
        doctorDiv.querySelectorAll('select, input').forEach(el => el.disabled = !isDoctor);
        nurseDiv.querySelectorAll('select, input').forEach(el => el.disabled = !isNurse);
    }

    document.getElementById('role').addEventListener('change', function () {
        toggleRoleFields(this.value);
    });

    // Run on page load (for old() repopulation)
    toggleRoleFields('{{ old('role', '') }}');
</script>
@endsection
