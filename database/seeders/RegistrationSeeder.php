<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\ClassModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $classes = ClassModel::where('status', 'published')->get();
        
        $participants = [
            ['name' => 'John Doe', 'email' => 'john.doe@gmail.com', 'phone' => '081234567890'],
            ['name' => 'Jane Smith', 'email' => 'jane.smith@gmail.com', 'phone' => '081234567891'],
            ['name' => 'Ahmad Rizki', 'email' => 'ahmad.rizki@gmail.com', 'phone' => '081234567892'],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti.nur@gmail.com', 'phone' => '081234567893'],
            ['name' => 'Budi Santoso', 'email' => 'budi.santoso@gmail.com', 'phone' => '081234567894'],
            ['name' => 'Maya Sari', 'email' => 'maya.sari@gmail.com', 'phone' => '081234567895'],
            ['name' => 'David Chen', 'email' => 'david.chen@gmail.com', 'phone' => '081234567896'],
            ['name' => 'Lisa Wong', 'email' => 'lisa.wong@gmail.com', 'phone' => '081234567897'],
            ['name' => 'Rahman Hidayat', 'email' => 'rahman.hidayat@gmail.com', 'phone' => '081234567898'],
            ['name' => 'Anita Dewi', 'email' => 'anita.dewi@gmail.com', 'phone' => '081234567899'],
            ['name' => 'Michael Johnson', 'email' => 'michael.j@gmail.com', 'phone' => '081234567800'],
            ['name' => 'Sarah Connor', 'email' => 'sarah.connor@gmail.com', 'phone' => '081234567801'],
            ['name' => 'Rudi Tabuti', 'email' => 'rudi.tabuti@gmail.com', 'phone' => '081234567802'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@gmail.com', 'phone' => '081234567803'],
            ['name' => 'Alex Turner', 'email' => 'alex.turner@gmail.com', 'phone' => '081234567804'],
        ];

        $statuses = ['pending', 'approved', 'completed', 'rejected'];
        $paymentStatuses = ['pending', 'paid', 'cancelled'];
        $paymentMethods = ['bank_transfer', 'e_wallet', 'credit_card', 'cash'];
        $genders = ['male', 'female'];
        $occupations = ['Student', 'Software Engineer', 'Designer', 'Marketer', 'Entrepreneur', 'Freelancer', 'Manager', 'Consultant'];

        foreach ($classes as $class) {
            // Create random registrations for each class
            $registrationCount = min($class->current_participants, count($participants));
            $selectedParticipants = collect($participants)->random($registrationCount);
            
            foreach ($selectedParticipants as $index => $participant) {
                $registrationStatus = $statuses[array_rand($statuses)];
                $paymentStatus = $paymentStatuses[array_rand($paymentStatuses)];
                
                // If completed, payment should be paid
                if ($registrationStatus === 'completed') {
                    $paymentStatus = 'paid';
                }
                
                Registration::create([
                    'class_id' => $class->id,
                    'participant_name' => $participant['name'],
                    'participant_email' => $participant['email'],
                    'participant_phone' => $participant['phone'],
                    'participant_birth_date' => fake()->dateTimeBetween('-40 years', '-18 years')->format('Y-m-d'),
                    'gender' => $genders[array_rand($genders)],
                    'address' => fake()->address(),
                    'occupation' => $occupations[array_rand($occupations)],
                    'notes' => fake()->optional()->sentence(),
                    'paid_amount' => $class->discount_price ?? $class->price,
                    'payment_status' => $paymentStatus,
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'payment_date' => $paymentStatus === 'paid' ? fake()->dateTimeBetween('-30 days', 'now') : null,
                    'registration_status' => $registrationStatus,
                    'registration_code' => 'REG-' . strtoupper(Str::random(8)),
                    'created_at' => fake()->dateTimeBetween('-60 days', 'now'),
                ]);
            }
        }
    }
}
