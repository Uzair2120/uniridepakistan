<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\Gender;
use App\Enums\RideStatus;
use App\Enums\RideType;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Ride;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DemoSeeder extends Seeder
{
    /**
     * Seed local development demo students, rides, bookings, and chat messages.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $password = (string) config('uniride.demo_password', '');
        if ($password === '') {
            throw new RuntimeException('DEMO_PASSWORD must be configured in .env before running DemoSeeder.');
        }

        $lums = University::query()->where('name', 'Lahore University of Management Sciences')->firstOrFail();
        $nust = University::query()->where('name', 'National University of Sciences and Technology')->firstOrFail();
        $ku = University::query()->where('name', 'University of Karachi')->firstOrFail();

        $students = [
            'driver1' => [
                'name' => 'Hamza Tariq',
                'email' => 'driver1@lums.edu.pk',
                'phone' => '+923001112201',
                'gender' => Gender::Male,
                'student_id' => 'LUMS-24-001',
                'university_id' => $lums->id,
                'vehicle_details' => 'White Honda City 2021',
            ],
            'driver2' => [
                'name' => 'Ayesha Siddiqui',
                'email' => 'driver2@nust.edu.pk',
                'phone' => '+923001112202',
                'gender' => Gender::Female,
                'student_id' => 'NUST-24-002',
                'university_id' => $nust->id,
                'vehicle_details' => 'Silver Suzuki Swift 2022',
            ],
            'driver3' => [
                'name' => 'Bilal Ahmed',
                'email' => 'driver3@ku.edu.pk',
                'phone' => '+923001112203',
                'gender' => Gender::Male,
                'student_id' => 'KU-24-003',
                'university_id' => $ku->id,
                'vehicle_details' => 'Grey Toyota Corolla 2020',
            ],
            'passenger1' => [
                'name' => 'Zainab Fatima',
                'email' => 'passenger1@lums.edu.pk',
                'phone' => '+923001112204',
                'gender' => Gender::Female,
                'student_id' => 'LUMS-24-004',
                'university_id' => $lums->id,
                'vehicle_details' => null,
            ],
            'passenger2' => [
                'name' => 'Usman Raza',
                'email' => 'passenger2@nust.edu.pk',
                'phone' => '+923001112205',
                'gender' => Gender::Male,
                'student_id' => 'NUST-24-005',
                'university_id' => $nust->id,
                'vehicle_details' => null,
            ],
            'passenger3' => [
                'name' => 'Hira Khan',
                'email' => 'passenger3@ku.edu.pk',
                'phone' => '+923001112206',
                'gender' => Gender::Female,
                'student_id' => 'KU-24-006',
                'university_id' => $ku->id,
                'vehicle_details' => null,
            ],
        ];

        $users = [];
        $hashedPassword = Hash::make($password);

        foreach ($students as $key => $data) {
            $user = User::query()->where('email', $data['email'])->first() ?? new User;
            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $hashedPassword,
                'phone' => $data['phone'],
                'gender' => $data['gender'],
                'student_id' => $data['student_id'],
                'vehicle_details' => $data['vehicle_details'],
            ]);
            $user->university_id = $data['university_id'];
            $user->role = UserRole::Student;
            $user->email_verified_at = now();
            $user->is_blocked = false;
            $user->save();

            $users[$key] = $user;
        }

        // Keep demo rides idempotent by skipping creation if demo rides already exist.
        if (Ride::query()->where('driver_id', $users['driver1']->id)->exists()) {
            return;
        }

        $today = now()->startOfDay();
        $seriesId = (string) Str::uuid();

        $rideDefinitions = [
            // Repeat series (3 rides)
            [
                'driver' => $users['driver1'],
                'from' => 'Model Town Link Road',
                'to' => 'LUMS Main Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDay()->format('Y-m-d'),
                'time' => '08:30:00',
                'seats' => 3,
                'price' => 250,
                'women_only' => false,
                'series_id' => $seriesId,
                'notes' => 'AC car, leaving promptly at 8:30 AM.',
            ],
            [
                'driver' => $users['driver1'],
                'from' => 'Model Town Link Road',
                'to' => 'LUMS Main Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(3)->format('Y-m-d'),
                'time' => '08:30:00',
                'seats' => 3,
                'price' => 250,
                'women_only' => false,
                'series_id' => $seriesId,
                'notes' => 'AC car, leaving promptly at 8:30 AM.',
            ],
            [
                'driver' => $users['driver1'],
                'from' => 'Model Town Link Road',
                'to' => 'LUMS Main Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(5)->format('Y-m-d'),
                'time' => '08:30:00',
                'seats' => 3,
                'price' => 250,
                'women_only' => false,
                'series_id' => $seriesId,
                'notes' => 'AC car, leaving promptly at 8:30 AM.',
            ],
            // Women-only ride
            [
                'driver' => $users['driver2'],
                'from' => 'F-10 Markaz',
                'to' => 'NUST H-12 Gate 1',
                'type' => RideType::Local,
                'date' => $today->copy()->addDay()->format('Y-m-d'),
                'time' => '09:00:00',
                'seats' => 3,
                'price' => 200,
                'women_only' => true,
                'series_id' => null,
                'notes' => 'Women-only morning ride via Kashmir Highway.',
            ],
            // Intercity ride
            [
                'driver' => $users['driver1'],
                'from' => 'Lahore Thokar Niaz Baig',
                'to' => 'Islamabad Faizabad',
                'type' => RideType::Intercity,
                'date' => $today->copy()->addDays(4)->format('Y-m-d'),
                'time' => '14:00:00',
                'seats' => 3,
                'price' => 1800,
                'women_only' => false,
                'series_id' => null,
                'notes' => 'M-2 Motorway, one light bag per passenger.',
            ],
            // Additional upcoming rides across universities
            [
                'driver' => $users['driver3'],
                'from' => 'Gulshan-e-Iqbal Block 13D',
                'to' => 'KU Silver Jubilee Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDay()->format('Y-m-d'),
                'time' => '08:15:00',
                'seats' => 3,
                'price' => 150,
                'women_only' => false,
                'series_id' => null,
                'notes' => null,
            ],
            [
                'driver' => $users['driver3'],
                'from' => 'Clifton Block 5',
                'to' => 'KU Masken Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(2)->format('Y-m-d'),
                'time' => '10:00:00',
                'seats' => 2,
                'price' => 300,
                'women_only' => false,
                'series_id' => null,
                'notes' => null,
            ],
            [
                'driver' => $users['driver2'],
                'from' => 'G-11 Markaz',
                'to' => 'NUST H-12 Gate 2',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(2)->format('Y-m-d'),
                'time' => '11:30:00',
                'seats' => 3,
                'price' => 180,
                'women_only' => false,
                'series_id' => null,
                'notes' => null,
            ],
            [
                'driver' => $users['driver1'],
                'from' => 'Johar Town Expo Centre',
                'to' => 'LUMS DHA Phase 4 Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(2)->format('Y-m-d'),
                'time' => '13:00:00',
                'seats' => 4,
                'price' => 220,
                'women_only' => false,
                'series_id' => null,
                'notes' => null,
            ],
            [
                'driver' => $users['driver2'],
                'from' => 'Bahria Town Phase 4',
                'to' => 'NUST H-12 Main Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(5)->format('Y-m-d'),
                'time' => '08:45:00',
                'seats' => 3,
                'price' => 350,
                'women_only' => true,
                'series_id' => null,
                'notes' => null,
            ],
            [
                'driver' => $users['driver3'],
                'from' => 'North Nazimabad Block H',
                'to' => 'University of Karachi',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(6)->format('Y-m-d'),
                'time' => '09:15:00',
                'seats' => 3,
                'price' => 200,
                'women_only' => false,
                'series_id' => null,
                'notes' => null,
            ],
            [
                'driver' => $users['driver1'],
                'from' => 'Gulberg Main Boulevard',
                'to' => 'LUMS Main Gate',
                'type' => RideType::Local,
                'date' => $today->copy()->addDays(7)->format('Y-m-d'),
                'time' => '09:00:00',
                'seats' => 3,
                'price' => 200,
                'women_only' => false,
                'series_id' => null,
                'notes' => null,
            ],
        ];

        $createdRides = [];
        foreach ($rideDefinitions as $def) {
            $ride = new Ride([
                'from_location' => $def['from'],
                'to_location' => $def['to'],
                'ride_type' => $def['type'],
                'ride_date' => $def['date'],
                'ride_time' => $def['time'],
                'total_seats' => $def['seats'],
                'available_seats' => $def['seats'],
                'price_per_seat' => $def['price'],
                'women_only' => $def['women_only'],
                'notes' => $def['notes'],
                'status' => RideStatus::Open,
            ]);
            $ride->driver_id = $def['driver']->id;
            $ride->university_id = (int) $def['driver']->university_id;
            $ride->series_id = $def['series_id'];
            $ride->save();

            $createdRides[] = $ride;
        }

        // Accepted booking + chat messages on first ride
        $firstRide = $createdRides[0];
        $acceptedBooking = new Booking(['seats' => 1]);
        $acceptedBooking->ride_id = $firstRide->id;
        $acceptedBooking->passenger_id = $users['passenger1']->id;
        $acceptedBooking->status = BookingStatus::Accepted;
        $acceptedBooking->save();

        $firstRide->available_seats = $firstRide->total_seats - 1;
        $firstRide->save();

        // Pending booking on NUST ride
        $nustRide = $createdRides[7];
        $pendingBooking = new Booking(['seats' => 1]);
        $pendingBooking->ride_id = $nustRide->id;
        $pendingBooking->passenger_id = $users['passenger2']->id;
        $pendingBooking->status = BookingStatus::Pending;
        $pendingBooking->save();

        // Pending booking on KU ride
        $kuRide = $createdRides[5];
        $kuBooking = new Booking(['seats' => 1]);
        $kuBooking->ride_id = $kuRide->id;
        $kuBooking->passenger_id = $users['passenger3']->id;
        $kuBooking->status = BookingStatus::Pending;
        $kuBooking->save();

        // Chat messages
        $msg1 = new Message(['body' => 'Assalam o Alaikum! Will you pick up near Model Town Bank Stop?']);
        $msg1->ride_id = $firstRide->id;
        $msg1->booking_id = $acceptedBooking->id;
        $msg1->sender_id = $users['passenger1']->id;
        $msg1->save();

        $msg2 = new Message(['body' => 'Wa Alaikum Assalam! Yes, I will be there at 8:25 AM sharp.']);
        $msg2->ride_id = $firstRide->id;
        $msg2->booking_id = $acceptedBooking->id;
        $msg2->sender_id = $users['driver1']->id;
        $msg2->save();
    }
}
