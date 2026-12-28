<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Registration;
use App\Models\Patient;
use App\Models\Doctor;
use Carbon\Carbon;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();
        $doctors = Doctor::all();

        if ($patients->isEmpty() || $doctors->isEmpty()) {
            $this->command->warn('Patient atau Doctor kosong, seeder dibatalkan.');
            return;
        }

        $statuses = ['waiting', 'in_progress', 'done', 'cancelled'];

        for ($i = 1; $i <= 30; $i++) {
            Registration::create([
                'patient_id' => $patients->random()->id,
                'doctor_id' => $doctors->random()->id,
                'registration_date' => Carbon::now()->subDays(rand(0, 30))->toDateString(),
                'complaint' => 'Keluhan contoh nomor ' . $i,
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}