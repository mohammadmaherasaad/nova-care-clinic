<?php

namespace Database\Seeders;

use App\Models\MedicalService;
use Illuminate\Database\Seeder;

class MedicalServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'General Consultation', 'department' => 'General', 'description' => 'Primary healthcare consultation for general health issues and routine check-ups.', 'price' => 50, 'icon' => 'stethoscope'],
            ['name' => 'Cardiology Check-up', 'department' => 'Cardiology', 'description' => 'Comprehensive heart health evaluation including ECG and blood pressure monitoring.', 'price' => 80, 'icon' => 'heart'],
            ['name' => 'Pediatrics Consultation', 'department' => 'Pediatrics', 'description' => 'Specialized healthcare for infants, children, and adolescents.', 'price' => 60, 'icon' => 'baby'],
            ['name' => 'Orthopedic Assessment', 'department' => 'Orthopedics', 'description' => 'Evaluation and treatment of bone, joint, and muscle conditions.', 'price' => 90, 'icon' => 'bone'],
            ['name' => 'Dermatology Consultation', 'department' => 'Dermatology', 'description' => 'Diagnosis and treatment of skin, hair, and nail conditions.', 'price' => 70, 'icon' => 'skin'],
            ['name' => 'Blood Test', 'department' => 'Laboratory', 'description' => 'Complete blood count, metabolic panel, and other laboratory tests.', 'price' => 35, 'icon' => 'flask'],
            ['name' => 'X-Ray', 'department' => 'Radiology', 'description' => 'Digital X-ray imaging for bone and tissue examination.', 'price' => 45, 'icon' => 'scan'],
            ['name' => 'Ultrasound', 'department' => 'Radiology', 'description' => 'Non-invasive imaging for internal organ examination.', 'price' => 65, 'icon' => 'scan'],
        ];

        foreach ($services as $service) {
            MedicalService::create($service);
        }
    }
}
