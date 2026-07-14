<?php

namespace Database\Seeders;

use App\Models\DoctorProfile;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Management
        User::create([
            'name' => 'Dr. Sarah Johnson',
            'email' => 'management@clinic.com',
            'password' => Hash::make('password'),
            'role' => 'management',
            'gender' => 'female',
            'phone' => '0791234567',
            'is_active' => true,
        ]);

        // Admin
        User::create([
            'name' => 'Ahmad Al-Khalidi',
            'email' => 'admin@clinic.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'gender' => 'male',
            'phone' => '0791234568',
            'is_active' => true,
        ]);

        // Receptionist
        User::create([
            'name' => 'Lina Al-Saleh',
            'email' => 'receptionist@clinic.com',
            'password' => Hash::make('password'),
            'role' => 'receptionist',
            'gender' => 'female',
            'phone' => '0791234569',
            'is_active' => true,
        ]);
        

        // Doctors
        $doctors = [
            ['name' => 'Dr. Omar Hassan', 'email' => 'dr.omar@clinic.com', 'gender' => 'male', 'specialty' => 'Cardiology', 'department' => 'Cardiology', 'experience' => 12, 'fee' => 80],
            ['name' => 'Dr. Layla Nasser', 'email' => 'dr.layla@clinic.com', 'gender' => 'female', 'specialty' => 'Pediatrics', 'department' => 'Pediatrics', 'experience' => 8, 'fee' => 60],
            ['name' => 'Dr. Khaled Mansour', 'email' => 'dr.khaled@clinic.com', 'gender' => 'male', 'specialty' => 'Orthopedics', 'department' => 'Orthopedics', 'experience' => 15, 'fee' => 90],
            ['name' => 'Dr. Rania Al-Masri', 'email' => 'dr.rania@clinic.com', 'gender' => 'female', 'specialty' => 'Dermatology', 'department' => 'Dermatology', 'experience' => 6, 'fee' => 70],
            ['name' => 'Dr. Yousef Barakat', 'email' => 'dr.yousef@clinic.com', 'gender' => 'male', 'specialty' => 'General Medicine', 'department' => 'General', 'experience' => 10, 'fee' => 50],
        ];

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'sunday'];

        foreach ($doctors as $d) {
            $user = User::create([
                'name' => $d['name'],
                'email' => $d['email'],
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'gender' => $d['gender'],
                'phone' => '079' . rand(1000000, 9999999),
                'is_active' => true,
            ]);

            DoctorProfile::create([
                'user_id' => $user->id,
                'specialty' => $d['specialty'],
                'department' => $d['department'],
                'experience_years' => $d['experience'],
                'consultation_fee' => $d['fee'],
                'bio' => "Experienced {$d['specialty']} specialist with {$d['experience']} years of clinical practice.",
            ]);

            foreach ($days as $day) {
                WorkingHour::create([
                    'user_id' => $user->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00',
                    'end_time' => '17:00',
                    'is_available' => true,
                ]);
            }
        }

        // Nurses
        $nurses = [
            ['name' => 'Sara Mahmoud', 'email' => 'nurse.sara@clinic.com', 'gender' => 'female', 'dept' => 'General', 'view' => true, 'update' => true],
            ['name' => 'Ali Darwish', 'email' => 'nurse.ali@clinic.com', 'gender' => 'male', 'dept' => 'Cardiology', 'view' => true, 'update' => false],
        ];

        foreach ($nurses as $n) {
            $user = User::create([
                'name' => $n['name'],
                'email' => $n['email'],
                'password' => Hash::make('password'),
                'role' => 'nurse',
                'gender' => $n['gender'],
                'phone' => '079' . rand(1000000, 9999999),
                'is_active' => true,
            ]);

            NurseProfile::create([
                'user_id' => $user->id,
                'department' => $n['dept'],
                'can_view_records' => $n['view'],
                'can_update_records' => $n['update'],
            ]);
        }

        // Patients
        $patients = [
            ['name' => 'Mohammad Al-Amin', 'email' => 'patient@clinic.com', 'gender' => 'male', 'dob' => '1990-05-15', 'blood' => 'O+'],
            ['name' => 'Fatima Al-Rashid', 'email' => 'fatima@clinic.com', 'gender' => 'female', 'dob' => '1985-08-22', 'blood' => 'A+'],
            ['name' => 'Khalid Noor', 'email' => 'khalid@clinic.com', 'gender' => 'male', 'dob' => '1995-03-10', 'blood' => 'B+'],
        ];

        foreach ($patients as $p) {
            $user = User::create([
                'name' => $p['name'],
                'email' => $p['email'],
                'password' => Hash::make('password'),
                'role' => 'patient',
                'gender' => $p['gender'],
                'date_of_birth' => $p['dob'],
                'phone' => '079' . rand(1000000, 9999999),
                'is_active' => true,
            ]);

            PatientProfile::create([
                'user_id' => $user->id,
                'blood_type' => $p['blood'],
            ]);
        }
    }
}
