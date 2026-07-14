@extends('layouts.app')
@section('title', 'Users & Staff')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Users & Staff</h2>
    <a href="{{ route('admin.users.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add User
    </a>
</div>

<div class="card mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="w-36">
            <select name="role" class="form-select">
                <option value="">All Roles</option>
                @foreach(['patient','doctor','nurse','admin','management'] as $r)
                    <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-48">
            <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Search by name...">
        </div>
        <button type="submit" class="btn-primary">Search</button>
        <a href="{{ route('admin.users') }}" class="btn-secondary">Clear</a>
    </form>
</div>

<div class="card p-0">
    <div class="table-container">
        <table class="table">
            <thead>
                @php $showSpecialty = !request('role') || in_array(request('role'), ['doctor','nurse']); @endphp
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    @if($showSpecialty)<th>Specialty / Dept</th>@endif
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-semibold
                                @if($user->role === 'doctor') bg-blue-100 text-blue-700
                                @elseif($user->role === 'nurse') bg-pink-100 text-pink-700
                                @elseif($user->role === 'admin') bg-orange-100 text-orange-700
                                @elseif($user->role === 'management') bg-purple-100 text-purple-700
                                @else bg-green-100 text-green-700 @endif">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge-{{ ['doctor'=>'blue','nurse'=>'purple','admin'=>'yellow','management'=>'purple','patient'=>'green'][$user->role] ?? 'gray' }} capitalize">{{ $user->role }}</span></td>
                    @if($showSpecialty)
                    <td class="text-gray-500 text-sm">
                        @if($user->isDoctor()) {{ $user->doctorProfile?->specialty ?? '—' }}
                        @elseif($user->isNurse()) {{ $user->nurseProfile?->department ?? '—' }}
                        @else — @endif
                    </td>
                    @endif
                    <td class="text-gray-500">{{ $user->phone ?? '—' }}</td>
                    <td>
                        @if($user->is_active)
                            <span class="badge-green">Active</span>
                        @else
                            <span class="badge-red">Inactive</span>
                        @endif
                    </td>
                    <td class="text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-sm {{ $user->is_active ? 'text-red-500 hover:underline' : 'text-green-600 hover:underline' }}">
                                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            @endif
                            @if($user->isLocked())
                            <form method="POST" action="{{ route('admin.users.unlock', $user) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-sm text-yellow-600 hover:underline">
                                    Unlock
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-10 text-gray-400">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $users->withQueryString()->links() }}</div>
</div>
@endsection
