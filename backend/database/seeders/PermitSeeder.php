<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permit;

class PermitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permit::updateOrCreate(
            [
                'applicant_name' => 'Reginald P. Bureaucrat',
                'permit_type' => 'Excessive Garden Gnome Ownership',
            ],
            [
                'description' => 'Applicant wishes to display a fourth garden gnome',
                'status' => 'submitted',
                'application_fee' => 12.50,
            ],
        );
        Permit::updateOrCreate(
            [
                'applicant_name' => 'Susan Clipboard',
                'permit_type' => 'Emergency Socks-with-Sandals Waiver',
            ],
            [
                'description' => 'Applicant claims the sandals are orthopedic.',
                'status' => 'needs_more_paperwork',
                'application_fee' => 7.25,
            ],
        );
        Permit::updateOrCreate(
            [
                'applicant_name' => 'Gary Lunchroom',
                'permit_type' => 'Office Microwave Fish Reheating License',
            ],
            [
                'description' => 'Applicant requests permission to reheat haddock twice weekly.',
                'status' => 'rejected',
                'application_fee' => 150.00,
            ],
        );
    }
}
