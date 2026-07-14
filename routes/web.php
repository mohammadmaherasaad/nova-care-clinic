<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\DoctorController as PatientDoctorController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\MedicalRecordController as DoctorMedicalRecordController;
use App\Http\Controllers\Nurse\DashboardController as NurseDashboardController;
use App\Http\Controllers\Nurse\MedicalRecordController as NurseMedicalRecordController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Management\DashboardController as ManagementDashboardController;
use App\Http\Controllers\Management\DoctorController as ManagementDoctorController;
use App\Http\Controllers\Management\FinancialController as ManagementFinancialController;
use App\Http\Controllers\Receptionist\DashboardController as ReceptionistDashboardController;
use App\Http\Controllers\Receptionist\AppointmentController as ReceptionistAppointmentController;
use App\Http\Controllers\Receptionist\PatientController as ReceptionistPatientController;
use App\Http\Controllers\Receptionist\FinancialController as ReceptionistFinancialController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\Auth\MustChangePasswordController;

// Notifications + Profile Photo (universal for all authenticated users)
Route::middleware('auth')->group(function () {
    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.read-all');

    Route::get('/notifications/unread-count', function () {
        return response()->json(['count' => auth()->user()->unreadNotifications()->count()]);
    })->name('notifications.unread-count');

    Route::post('/profile/photo', [ProfilePhotoController::class, 'upload'])->name('profile.photo.upload');
    Route::delete('/profile/photo', [ProfilePhotoController::class, 'destroy'])->name('profile.photo.destroy');
    Route::post('/password/change', [ChangePasswordController::class, 'update'])->name('password.change');
});

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/doctors', [HomeController::class, 'doctors'])->name('doctors');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/password/must-change', [MustChangePasswordController::class, 'show'])->name('password.must-change');
    Route::post('/password/must-change', [MustChangePasswordController::class, 'update'])->name('password.must-change.update');
});


// Redirect after login
Route::get('/dashboard', function () {
    return match(auth()->user()->role) {
        'doctor' => redirect()->route('doctor.dashboard'),
        'nurse' => redirect()->route('nurse.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        'management' => redirect()->route('management.dashboard'),
        'receptionist' => redirect()->route('receptionist.dashboard'),
        default => redirect()->route('patient.appointments'),
    };
})->name('dashboard')->middleware('auth');

// Patient routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/doctors', [PatientDoctorController::class, 'index'])->name('doctors');
    Route::get('/doctors/{doctor}', [PatientDoctorController::class, 'show'])->name('doctors.show');
    Route::get('/appointments', [PatientAppointmentController::class, 'index'])->name('appointments');
    Route::get('/appointments/book/{doctor}', [PatientAppointmentController::class, 'book'])->name('appointments.book');
    Route::post('/appointments/book/{doctor}', [PatientAppointmentController::class, 'store'])->name('appointments.store');
    Route::delete('/appointments/{appointment}', [PatientAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::patch('/appointments/{appointment}/accept-reassignment', [PatientAppointmentController::class, 'acceptReassignment'])->name('appointments.accept-reassignment');
    Route::patch('/appointments/{appointment}/reject-reassignment', [PatientAppointmentController::class, 'rejectReassignment'])->name('appointments.reject-reassignment');
    Route::get('/profile', [PatientProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [PatientProfileController::class, 'update'])->name('profile.update');
    Route::get('/medical-records', [\App\Http\Controllers\Patient\MedicalRecordController::class, 'index'])->name('medical-records');
});

// Doctor routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [DoctorAppointmentController::class, 'index'])->name('appointments');
    Route::get('/appointments/{appointment}', [DoctorAppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{appointment}/status', [DoctorAppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::patch('/appointments/{appointment}/cancel', [DoctorAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/assign', [DoctorAppointmentController::class, 'assign'])->name('appointments.assign');
    Route::get('/patients', [DoctorMedicalRecordController::class, 'patients'])->name('patients');
    Route::get('/patients/{patient}/records', [DoctorMedicalRecordController::class, 'index'])->name('records');
    Route::post('/patients/{patient}/records', [DoctorMedicalRecordController::class, 'store'])->name('records.store');
    Route::get('/profile', [DoctorDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [DoctorDashboardController::class, 'updateProfile'])->name('profile.update');
});

// Nurse routes
Route::middleware(['auth', 'role:nurse'])->prefix('nurse')->name('nurse.')->group(function () {
    Route::get('/dashboard', [NurseDashboardController::class, 'index'])->name('dashboard');
    Route::get('/patients', [NurseMedicalRecordController::class, 'patients'])->name('patients');
    Route::get('/patients/{patient}/records', [NurseMedicalRecordController::class, 'index'])->name('records');
    Route::post('/patients/{patient}/records', [NurseMedicalRecordController::class, 'store'])->name('records.store');
    Route::get('/appointments/{appointment}/assess', [NurseMedicalRecordController::class, 'assess'])->name('appointment.assess');
    Route::post('/appointments/{appointment}/assess', [NurseMedicalRecordController::class, 'assessStore'])->name('appointment.assess.store');
    Route::get('/profile', [NurseDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [NurseDashboardController::class, 'updateProfile'])->name('profile.update');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments');
    Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::put('/appointments/{appointment}', [AdminAppointmentController::class, 'update'])->name('appointments.update');
    Route::patch('/appointments/{appointment}/cancel', [AdminAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/assign', [AdminAppointmentController::class, 'assign'])->name('appointments.assign');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
    Route::patch('/users/{user}/unlock', [AdminUserController::class, 'unlock'])->name('users.unlock');
    Route::patch('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
    Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');
});

// Management routes
Route::middleware(['auth', 'role:management'])->prefix('management')->name('management.')->group(function () {
    Route::get('/dashboard', [ManagementDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ManagementDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [ManagementDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/doctors', [ManagementDoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/{doctor}/edit', [ManagementDoctorController::class, 'edit'])->name('doctors.edit');
    Route::put('/doctors/{doctor}', [ManagementDoctorController::class, 'update'])->name('doctors.update');
    Route::get('/financial', [ManagementFinancialController::class, 'index'])->name('financial');
});

// Receptionist routes
Route::middleware(['auth', 'role:receptionist'])->prefix('receptionist')->name('receptionist.')->group(function () {
    Route::get('/dashboard', [ReceptionistDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ReceptionistDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [ReceptionistDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/appointments', [ReceptionistAppointmentController::class, 'index'])->name('appointments');
    Route::get('/appointments/create', [ReceptionistAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [ReceptionistAppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/checkin', [ReceptionistAppointmentController::class, 'checkIn'])->name('appointments.checkin');
    Route::patch('/appointments/{appointment}/cancel', [ReceptionistAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('/appointments/{appointment}/reassign', [ReceptionistAppointmentController::class, 'showReassign'])->name('appointments.reassign.show');
    Route::post('/appointments/{appointment}/reassign', [ReceptionistAppointmentController::class, 'reassign'])->name('appointments.reassign');
    Route::get('/patients', [ReceptionistPatientController::class, 'index'])->name('patients');
    Route::get('/patients/create', [ReceptionistPatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [ReceptionistPatientController::class, 'store'])->name('patients.store');
    Route::get('/financial', [ReceptionistFinancialController::class, 'index'])->name('financial');
    Route::patch('/financial/{document}/paid', [ReceptionistFinancialController::class, 'markPaid'])->name('financial.paid');
});
