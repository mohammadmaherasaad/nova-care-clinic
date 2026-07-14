<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DoctorProfile;
use App\Models\NurseProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        if ($request->role) $query->where('role', $request->role);
        if ($request->search) $query->where('name', 'like', '%' . $request->search . '%');

        $users = $query->with('doctorProfile', 'nurseProfile')->orderByDesc('created_at')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:doctor,nurse,admin,management,receptionist',
            'phone' => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'gender' => 'nullable|in:male,female',
            'specialty' => 'required_if:role,doctor|nullable|string',
            'department' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'gender' => $request->gender,
        ]);

        if ($request->role === 'doctor') {
            DoctorProfile::create(['user_id' => $user->id, 'specialty' => $request->specialty, 'department' => $request->department]);
        } elseif ($request->role === 'nurse') {
            NurseProfile::create(['user_id' => $user->id, 'department' => $request->department]);
        }

        ActivityLog::record('user_created', "New {$request->role} account created: {$user->name}", $user);
        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $user->load('doctorProfile', 'nurseProfile');
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'specialty' => 'required_if:role,doctor|nullable|string',
            'department' => 'nullable|string',
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        if ($user->isDoctor()) {
            $user->doctorProfile()->updateOrCreate(['user_id' => $user->id], $request->only('specialty', 'department', 'experience_years'));
        } elseif ($user->isNurse()) {
            $user->nurseProfile()->updateOrCreate(['user_id' => $user->id], [
                'department' => $request->department,
                'can_view_records' => $request->boolean('can_view_records'),
                'can_update_records' => $request->boolean('can_update_records'),
            ]);
        }

        ActivityLog::record('user_updated', "User account updated: {$user->name}", $user);
        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        ActivityLog::record('user_toggled', "User {$user->name} {$status}", $user);
        return back()->with('success', "User {$status} successfully.");
    }

    public function unlock(User $user)
    {
        $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);
        ActivityLog::record('user_unlocked', "User {$user->name} manually unlocked", $user);
        return back()->with('success', "User {$user->name} has been unlocked.");
    }

    public function resetPassword(User $user)
    {
        $user->update([
            'password'              => Hash::make(\Illuminate\Support\Str::random(32)),
            'force_password_change' => true,
        ]);
        ActivityLog::record('password_reset', "Password reset for user: {$user->name}", $user);
        return back()->with('success', "Password for {$user->name} has been reset. They can now log in with their email only.");
    }
}

