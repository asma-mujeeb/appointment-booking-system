<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Provider;
use App\Models\Service;
use App\Models\AvailabilitySlot;
use App\Models\Appointment;
use App\Models\Review;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::firstOrCreate([
            'email' => 'admin@bookease.com',
        ], [
            'name'     => 'Super Admin',
            'role'     => 'admin',
            'password' => Hash::make('password'),
            'phone'    => '+1234567890',
        ]);

        // Demo Providers
        $providerUsers = [
            ['name' => 'Dr. Sarah Johnson',  'email' => 'sarah@bookease.com',  'spec' => 'Cardiologist',       'cat' => 'doctor',     'fee' => 150, 'exp' => 12],
            ['name' => 'Dr. Michael Chen',   'email' => 'michael@bookease.com','spec' => 'Dermatologist',      'cat' => 'doctor',     'fee' => 120, 'exp' => 8],
            ['name' => 'Sophia Style',       'email' => 'sophia@bookease.com', 'spec' => 'Hair & Beauty Stylist','cat' => 'salon',   'fee' => 80,  'exp' => 6],
            ['name' => 'Alex Consulting',    'email' => 'alex@bookease.com',   'spec' => 'Business Consultant', 'cat' => 'consultant', 'fee' => 200, 'exp' => 15],
        ];

        foreach ($providerUsers as $data) {
            $user = User::firstOrCreate([
                'email' => $data['email'],
            ], [
                'name'     => $data['name'],
                'role'     => 'provider',
                'password' => Hash::make('password'),
                'phone'    => '+10000000' . rand(100, 999),
            ]);

            $provider = Provider::create([
                'user_id'               => $user->id,
                'specialization'        => $data['spec'],
                'bio'                   => "Experienced {$data['spec']} with {$data['exp']} years of practice.",
                'fee'                   => $data['fee'],
                'address'               => '123 Medical Plaza, New York, NY',
                'category'              => $data['cat'],
                'is_approved'           => true,
                'experience_years'      => $data['exp'],
                'consultation_duration' => 30,
            ]);

            // Services per provider
            $services = match($data['cat']) {
                'doctor'     => [
                    ['name' => 'General Consultation', 'duration' => 30, 'price' => $data['fee']],
                    ['name' => 'Follow-up Visit',      'duration' => 20, 'price' => $data['fee'] * 0.7],
                    ['name' => 'Specialist Exam',      'duration' => 45, 'price' => $data['fee'] * 1.5],
                ],
                'salon'      => [
                    ['name' => 'Haircut & Style', 'duration' => 60,  'price' => 60],
                    ['name' => 'Color Treatment', 'duration' => 120, 'price' => 120],
                    ['name' => 'Facial',          'duration' => 45,  'price' => 55],
                ],
                'consultant' => [
                    ['name' => 'Strategy Session',  'duration' => 60,  'price' => 200],
                    ['name' => 'Business Audit',    'duration' => 90,  'price' => 300],
                    ['name' => 'Quick Advice Call', 'duration' => 30,  'price' => 100],
                ],
                default => [['name' => 'Consultation', 'duration' => 30, 'price' => $data['fee']]],
            };

            foreach ($services as $svc) {
                Service::create([
                    'provider_id'      => $provider->id,
                    'name'             => $svc['name'],
                    'description'      => "Professional {$svc['name']} service.",
                    'duration_minutes' => $svc['duration'],
                    'price'            => $svc['price'],
                ]);
            }

            // Availability slots – next 14 days, Mon-Sat, 9am-5pm, 30-min slots
            $times = ['09:00','09:30','10:00','10:30','11:00','11:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30'];
            for ($d = 0; $d < 14; $d++) {
                $date = Carbon::today()->addDays($d);
                if ($date->dayOfWeek === Carbon::SUNDAY) continue;

                foreach ($times as $time) {
                    $start = Carbon::parse("{$date->toDateString()} $time");
                    $end   = $start->copy()->addMinutes(30);
                    AvailabilitySlot::create([
                        'provider_id' => $provider->id,
                        'date'        => $date->toDateString(),
                        'start_time'  => $start->format('H:i'),
                        'end_time'    => $end->format('H:i'),
                    ]);
                }
            }
        }

        // Demo Customer
        User::firstOrCreate([
            'email' => 'customer@bookease.com',
        ], [
            'name'     => 'John Customer',
            'role'     => 'customer',
            'password' => Hash::make('password'),
            'phone'    => '+15551234567',
        ]);

        // Sample appointments and reviews
        $customer = User::where('email', 'customer@bookease.com')->first();
        $providers = Provider::all();

        foreach ($providers->take(2) as $provider) {
            $slot = $provider->availabilitySlots()->first();
            $service = $provider->services()->first();

            if ($slot && $service) {
                $appointment = Appointment::create([
                    'customer_id' => $customer->id,
                    'provider_id' => $provider->id,
                    'service_id'  => $service->id,
                    'slot_id'     => $slot->id,
                    'date'        => Carbon::yesterday(),
                    'start_time'  => $slot->start_time,
                    'end_time'    => $slot->end_time,
                    'status'      => 'completed',
                    'approved_at' => Carbon::now()->subDays(1),
                ]);

                // Mark slot as booked
                $slot->update(['is_booked' => true]);

                // Create payment
                Payment::create([
                    'appointment_id' => $appointment->id,
                    'amount'         => $service->price,
                    'currency'       => 'USD',
                    'status'         => 'completed',
                    'payment_method' => 'mock',
                    'transaction_id' => 'mock_' . $appointment->id,
                    'paid_at'        => Carbon::now()->subDays(1),
                ]);

                // Create review
                Review::create([
                    'customer_id'   => $customer->id,
                    'provider_id'   => $provider->id,
                    'appointment_id' => $appointment->id,
                    'rating'        => rand(4, 5),
                    'comment'       => 'Great service! Highly recommended.',
                ]);
            }
        }

        $this->command->info('Seeded: admin@bookease.com, sarah@bookease.com, michael@bookease.com, sophia@bookease.com, alex@bookease.com, customer@bookease.com — all passwords: password');
    }
}
