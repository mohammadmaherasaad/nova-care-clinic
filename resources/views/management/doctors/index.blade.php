@extends('layouts.app')
@section('title', 'Staff Management')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Staff Management</h2>
        <p class="text-sm text-gray-500 mt-1">All clinic staff members</p>
    </div>
    <div class="text-right">
        <p class="text-3xl font-bold text-gray-900">{{ $counts['all'] }}</p>
        <p class="text-xs text-gray-400">Total Staff</p>
    </div>
</div>

@if(session('success'))
<div class="mb-5 flex items-center gap-3 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm">
    <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
    {{ session('success') }}
</div>
@endif

{{-- Role stat cards --}}
@php
$roleCards = [
    'doctor'       => ['label'=>'Doctors',      'bg'=>'bg-blue-50',   'fg'=>'text-blue-700',   'border'=>'border-blue-200',  'dot'=>'bg-blue-500'],
    'nurse'        => ['label'=>'Nurses',        'bg'=>'bg-pink-50',   'fg'=>'text-pink-700',   'border'=>'border-pink-200',  'dot'=>'bg-pink-500'],
    'receptionist' => ['label'=>'Receptionists', 'bg'=>'bg-teal-50',   'fg'=>'text-teal-700',   'border'=>'border-teal-200',  'dot'=>'bg-teal-500'],
    'admin'        => ['label'=>'Admins',        'bg'=>'bg-orange-50', 'fg'=>'text-orange-700', 'border'=>'border-orange-200','dot'=>'bg-orange-500'],
];
@endphp

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    @foreach($roleCards as $key => $card)
    <a href="{{ route('management.doctors.index', ['role' => $key]) }}"
       class="flex items-center gap-3 p-4 rounded-2xl border transition-all
              {{ $role === $key
                  ? $card['bg'].' '.$card['border'].' ring-2 ring-offset-1 ring-blue-400'
                  : 'bg-white border-gray-100 hover:border-blue-200 hover:shadow-sm' }}">
        <div class="w-2.5 h-2.5 rounded-full {{ $card['dot'] }} flex-shrink-0"></div>
        <div>
            <p class="text-xl font-bold {{ $role === $key ? $card['fg'] : 'text-gray-900' }}">{{ $counts[$key] }}</p>
            <p class="text-xs {{ $role === $key ? $card['fg'] : 'text-gray-400' }}">{{ $card['label'] }}</p>
        </div>
    </a>
    @endforeach
</div>

{{-- All staff toggle --}}
<div class="flex items-center justify-between mb-4">
    <a href="{{ route('management.doctors.index', ['role' => 'all']) }}"
       class="text-sm font-medium {{ $role === 'all' ? 'text-blue-600' : 'text-gray-400 hover:text-blue-500' }} flex items-center gap-1.5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h7"/></svg>
        View all {{ $counts['all'] }} staff members
    </a>
</div>

{{-- Table --}}
<div class="card p-0 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
                <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Staff Member</th>
                <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Role</th>
                @if(in_array($role, ['doctor', 'all']))
                <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Specialty</th>
                <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Fee (JD)</th>
                <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Working Days</th>
                @endif
                @if($role === 'nurse')
                <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Department</th>
                @endif
                <th class="text-left px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="px-6 py-3.5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($staff as $member)
            @php
                $avatarBg = match($member->role) {
                    'doctor'       => 'bg-blue-100 text-blue-700',
                    'nurse'        => 'bg-pink-100 text-pink-700',
                    'receptionist' => 'bg-teal-100 text-teal-700',
                    'admin'        => 'bg-orange-100 text-orange-700',
                    default        => 'bg-gray-100 text-gray-700',
                };
                $badgeColor = match($member->role) {
                    'doctor'       => 'badge-blue',
                    'nurse'        => 'badge-purple',
                    'receptionist' => 'badge-green',
                    'admin'        => 'badge-yellow',
                    default        => 'badge-gray',
                };
            @endphp
            <tr class="hover:bg-blue-50/30 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if($member->avatar_url)
                            <img src="{{ $member->avatar_url }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                        @else
                            <div class="w-10 h-10 {{ $avatarBg }} rounded-xl flex items-center justify-center text-sm font-bold flex-shrink-0">
                                {{ strtoupper(substr($member->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">{{ $member->name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $member->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="{{ $badgeColor }} capitalize">{{ $member->role_label }}</span>
                </td>
                @if(in_array($role, ['doctor', 'all']))
                <td class="px-6 py-4 text-gray-600">{{ $member->isDoctor() ? ($member->doctorProfile?->specialty ?? '—') : '—' }}</td>
                <td class="px-6 py-4">
                    @if($member->isDoctor() && $member->doctorProfile?->consultation_fee)
                        <span class="font-semibold text-gray-900">{{ number_format($member->doctorProfile->consultation_fee, 0) }} JD</span>
                    @else
                        <span class="text-gray-400">—</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($member->isDoctor())
                        @php $days = $member->workingHours->pluck('day_of_week')->map(fn($d) => ucfirst(substr($d,0,3)))->implode(', '); @endphp
                        <span class="{{ $days ? 'text-gray-600' : 'text-gray-300 italic' }} text-xs">{{ $days ?: 'Not set' }}</span>
                    @else
                        <span class="text-gray-300">—</span>
                    @endif
                </td>
                @endif
                @if($role === 'nurse')
                <td class="px-6 py-4 text-gray-600">{{ $member->nurseProfile?->department ?? '—' }}</td>
                @endif
                <td class="px-6 py-4">
                    @if($member->is_active)
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Active
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 bg-red-50 px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-red-400 rounded-full"></span> Inactive
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    @if($member->isDoctor())
                        <a href="{{ route('management.doctors.edit', $member) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition-colors border border-blue-100">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="px-6 py-16 text-center">
                    <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="text-gray-400 text-sm">No staff found.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
