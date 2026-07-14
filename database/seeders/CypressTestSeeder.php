<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CypressTestSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = User::where('email', 'dr.omar@clinic.com')->first();

        if (!$doctor) return;

        // Create 10 extra patients
        $names = [
            ['name' => 'Rami Saleh',      'email' => 'rami@test.com',    'gender' => 'male',   'dob' => '1988-04-10'],
            ['name' => 'Nour Al-Din',     'email' => 'nour@test.com',    'gender' => 'female', 'dob' => '1993-07-22'],
            ['name' => 'Samir Khoury',    'email' => 'samir@test.com',   'gender' => 'male',   'dob' => '1975-11-05'],
            ['name' => 'Hana Mubarak',    'email' => 'hana@test.com',    'gender' => 'female', 'dob' => '1999-02-14'],
            ['name' => 'Tariq Zayed',     'email' => 'tariq@test.com',   'gender' => 'male',   'dob' => '1982-09-30'],
            ['name' => 'Lama Bishara',    'email' => 'lama@test.com',    'gender' => 'female', 'dob' => '1991-06-18'],
            ['name' => 'Jad Mansour',     'email' => 'jad@test.com',     'gender' => 'male',   'dob' => '1987-03-25'],
            ['name' => 'Rana Qasim',      'email' => 'rana@test.com',    'gender' => 'female', 'dob' => '1996-12-08'],
            ['name' => 'Walid Freij',     'email' => 'walid@test.com',   'gender' => 'male',   'dob' => '1980-08-17'],
            ['name' => 'Dima Al-Najjar',  'email' => 'dima@test.com',    'gender' => 'female', 'dob' => '2000-01-01'],
        ];

        $patients = [];
        foreach ($names as $p) {
            if (User::where('email', $p['email'])->exists()) continue;

            $user = User::create([
                'name'          => $p['name'],
                'email'         => $p['email'],
                'password'      => Hash::make('password'),
                'role'          => 'patient',
                'gender'        => $p['gender'],
                'date_of_birth' => $p['dob'],
                'phone'         => '079' . rand(1000000, 9999999),
                'is_active'     => true,
            ]);

            PatientProfile::create(['user_id' => $user->id]);
            $patients[] = $user;
        }

        // Create appointments spread across the last 3 months
        $statuses   = ['confirmed', 'completed', 'completed', 'completed', 'cancelled'];
        $times      = ['09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00', '14:00:00', '14:30:00'];

        foreach ($patients as $patient) {
            $date = now()->subDays(rand(1, 90))->format('Y-m-d');
            $time = $times[array_rand($times)];

            Appointment::create([
                'patient_id'       => $patient->id,
                'doctor_id'        => $doctor->id,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'status'           => $statuses[array_rand($statuses)],
                'created_by'       => $patient->id,
            ]);
        }

        echo "✓ Created " . count($patients) . " test patients + appointments\n";
    }
}
