<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Staff & Doctor Users (passwords securely hashed)
        $adminUser = User::create([
            'name' => 'Selvamani R. (Admin)',
            'email' => 'admin@arogyacare.in',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Nandhini K. (Front Desk)',
            'email' => 'reception@arogyacare.in',
            'password' => Hash::make('password'),
            'role' => 'receptionist',
        ]);

        $docUser1 = User::create([
            'name' => 'Dr. Karthikeyan Sundaram',
            'email' => 'karthikeyan@arogyacare.in',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $docUser2 = User::create([
            'name' => 'Dr. Meenakshi Rajagopal',
            'email' => 'meenakshi@arogyacare.in',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $docUser3 = User::create([
            'name' => 'Dr. Senthil Kumaravel',
            'email' => 'senthil@arogyacare.in',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        // 2. Doctors (3 Tamil Nadu Specialists)
        $slots = [
            '09:30 AM', '10:00 AM', '10:30 AM', '11:00 AM',
            '11:30 AM', '12:00 PM', '05:00 PM', '05:30 PM', '06:00 PM',
        ];

        $doctor1 = Doctor::create([
            'user_id' => $docUser1->id,
            'name' => 'Dr. Karthikeyan Sundaram',
            'specialization' => 'General Medicine & Diabetology',
            'qualification' => 'MBBS, MD (Gen. Med)',
            'registration_no' => 'TNMC-84521',
            'phone' => '9840123456',
            'consultation_fee' => 500.00,
            'room_no' => 'OPD-101',
            'available_slots' => $slots,
            'is_active' => true,
        ]);

        $doctor2 = Doctor::create([
            'user_id' => $docUser2->id,
            'name' => 'Dr. Meenakshi Rajagopal',
            'specialization' => 'Pediatrics & Neonatology',
            'qualification' => 'MBBS, DCH, MD (Ped)',
            'registration_no' => 'TNMC-91204',
            'phone' => '9840234567',
            'consultation_fee' => 600.00,
            'room_no' => 'OPD-102',
            'available_slots' => $slots,
            'is_active' => true,
        ]);

        $doctor3 = Doctor::create([
            'user_id' => $docUser3->id,
            'name' => 'Dr. Senthil Kumaravel',
            'specialization' => 'Cardiology & Internal Medicine',
            'qualification' => 'MBBS, MD, DM (Cardio)',
            'registration_no' => 'TNMC-77639',
            'phone' => '9840345678',
            'consultation_fee' => 800.00,
            'room_no' => 'OPD-103',
            'available_slots' => $slots,
            'is_active' => true,
        ]);

        // 3. Patients (10 Realistic Tamil Nadu Patients)
        $patientsData = [
            ['Aravindhan Natarajan', '9841011223', 34, 'Male', 'O+', 'Anna Nagar West, Chennai'],
            ['Kavitha Balasubramanian', '9841022334', 29, 'Female', 'B+', 'Adyar, Chennai'],
            ['Muthukumar Subramanian', '9842233445', 52, 'Male', 'A+', 'RS Puram, Coimbatore'],
            ['Priyadharshini Venkatesh', '9843044556', 41, 'Female', 'AB+', 'KK Nagar, Madurai'],
            ['Vigneshwaran Palanisamy', '9844055667', 26, 'Male', 'O-', 'Thillai Nagar, Trichy'],
            ['Lakshmi Narayanan', '9840166778', 63, 'Female', 'B-', 'Mylapore, Chennai'],
            ['Sivasubramanian Ramalingam', '9842777889', 47, 'Male', 'A-', 'Fairlands, Salem'],
            ['Divya Bharathi Krishnan', '9840888990', 8, 'Female', 'O+', 'Velachery, Chennai'],
            ['Saravanan Thirunavukkarasu', '9841999001', 38, 'Male', 'B+', 'T. Nagar, Chennai'],
            ['Janani Chandrasekaran', '9840511229', 55, 'Female', 'A+', 'Besant Nagar, Chennai'],
        ];

        $patients = [];
        $year = now()->format('Y');
        foreach ($patientsData as $index => $p) {
            $patients[] = Patient::create([
                'patient_code' => sprintf('HMS-%s-%04d', $year, $index + 1),
                'name' => $p[0],
                'phone' => $p[1],
                'age' => $p[2],
                'gender' => $p[3],
                'blood_group' => $p[4],
                'address' => $p[5],
            ]);
        }

        // 4. Today's Live Appointments & Sequential Tokens
        $today = now()->toDateString();

        $appointmentsSeed = [
            // Completed (with prescriptions & bills)
            [$patients[0], $doctor1, '09:30 AM', 1, 'Completed', 'New', 'Seasonal fever and throat pain'],
            [$patients[2], $doctor3, '10:00 AM', 2, 'Completed', 'Follow-up', 'Routine hypertension & ECG review'],
            [$patients[7], $doctor2, '10:30 AM', 3, 'Completed', 'New', 'Pediatric dry cough for 3 days'],
            // In Consultation
            [$patients[1], $doctor1, '11:00 AM', 4, 'In Consultation', 'New', 'Persistent migraine and fatigue'],
            [$patients[5], $doctor3, '11:30 AM', 5, 'In Consultation', 'Follow-up', 'Post-angioplasty 3-month checkup'],
            // Waiting
            [$patients[3], $doctor1, '12:00 PM', 6, 'Waiting', 'New', 'Fasting blood sugar review'],
            [$patients[4], $doctor1, '05:00 PM', 7, 'Waiting', 'New', 'Gastric discomfort'],
            [$patients[8], $doctor3, '05:30 PM', 8, 'Waiting', 'New', 'Chest tightness on exertion'],
        ];

        $createdAppointments = [];
        foreach ($appointmentsSeed as $row) {
            $createdAppointments[] = Appointment::create([
                'patient_id' => $row[0]->id,
                'doctor_id' => $row[1]->id,
                'appointment_date' => $today,
                'slot_time' => $row[2],
                'token_number' => $row[3],
                'status' => $row[4],
                'visit_type' => $row[5],
                'notes' => $row[6],
            ]);
        }

        // 5. Prescriptions for Completed Appointments
        $rx1 = Prescription::create([
            'appointment_id' => $createdAppointments[0]->id,
            'patient_id' => $patients[0]->id,
            'doctor_id' => $doctor1->id,
            'symptoms' => 'High-grade fever (101.2°F) for 2 days, sore throat, mild body ache.',
            'diagnosis' => 'Acute Viral Pharyngitis',
            'vitals' => ['bp' => '120/80 mmHg', 'temp' => '101.2 °F', 'pulse' => '88 bpm', 'weight' => '72 kg'],
            'advice' => 'Warm saline gargle 3 times daily. Drink plenty of fluids. Avoid cold beverages.',
            'follow_up_date' => now()->addDays(5)->toDateString(),
        ]);

        PrescriptionItem::insert([
            [
                'prescription_id' => $rx1->id,
                'medicine_name' => 'Tab. Dolo 650mg (Paracetamol)',
                'dosage' => '1-0-1',
                'timing' => 'After Food',
                'duration' => '3 Days',
                'instructions' => 'SOS if fever > 100°F',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prescription_id' => $rx1->id,
                'medicine_name' => 'Tab. Azithral 500mg (Azithromycin)',
                'dosage' => '1-0-0',
                'timing' => 'After Food',
                'duration' => '3 Days',
                'instructions' => 'Take at same time daily',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prescription_id' => $rx1->id,
                'medicine_name' => 'Cap. Pan-D (Pantoprazole + Domperidone)',
                'dosage' => '1-0-0',
                'timing' => 'Before Food',
                'duration' => '5 Days',
                'instructions' => '30 mins before breakfast',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $rx2 = Prescription::create([
            'appointment_id' => $createdAppointments[1]->id,
            'patient_id' => $patients[2]->id,
            'doctor_id' => $doctor3->id,
            'symptoms' => 'Occasional morning headache, mild pedal edema.',
            'diagnosis' => 'Essential Hypertension (Controlled)',
            'vitals' => ['bp' => '136/86 mmHg', 'temp' => '98.4 °F', 'pulse' => '76 bpm', 'weight' => '78 kg'],
            'advice' => 'Low-sodium diet (< 5g salt/day). 30 mins brisk walking daily.',
            'follow_up_date' => now()->addDays(15)->toDateString(),
        ]);

        PrescriptionItem::insert([
            [
                'prescription_id' => $rx2->id,
                'medicine_name' => 'Tab. Telma-H 40mg (Telmisartan + HCTZ)',
                'dosage' => '1-0-0',
                'timing' => 'After Food',
                'duration' => '15 Days',
                'instructions' => 'Morning after breakfast',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prescription_id' => $rx2->id,
                'medicine_name' => 'Tab. Ecosprin 75mg',
                'dosage' => '0-1-0',
                'timing' => 'After Food',
                'duration' => '15 Days',
                'instructions' => 'After lunch',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $rx3 = Prescription::create([
            'appointment_id' => $createdAppointments[2]->id,
            'patient_id' => $patients[7]->id,
            'doctor_id' => $doctor2->id,
            'symptoms' => 'Dry nocturnal cough for 3 days, no wheeze.',
            'diagnosis' => 'Upper Respiratory Tract Infection',
            'vitals' => ['bp' => 'N/A', 'temp' => '99.1 °F', 'pulse' => '96 bpm', 'weight' => '24 kg'],
            'advice' => 'Steam inhalation before sleep. Keep child hydrated.',
            'follow_up_date' => now()->addDays(4)->toDateString(),
        ]);

        PrescriptionItem::insert([
            [
                'prescription_id' => $rx3->id,
                'medicine_name' => 'Syp. Ascoril-D Junior',
                'dosage' => '5ml-0-5ml',
                'timing' => 'After Food',
                'duration' => '5 Days',
                'instructions' => 'Shake well before use',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prescription_id' => $rx3->id,
                'medicine_name' => 'Syp. Montair-LC Kid',
                'dosage' => '0-0-5ml',
                'timing' => 'Bedtime',
                'duration' => '5 Days',
                'instructions' => 'At night',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 6. Sample Bills (Consultation + Medicine Charges)
        $billsSeed = [
            [
                'bill_number' => sprintf('INV-%s-0001', $year),
                'appointment' => $createdAppointments[0],
                'patient' => $patients[0],
                'consultation_fee' => 500.00,
                'medicine_charges' => 285.00,
                'other_charges' => 0.00,
                'discount' => 0.00,
                'payment_mode' => 'UPI',
                'items' => [
                    ['Consultation — Dr. Karthikeyan Sundaram', 'Consultation', 1, 500.00],
                    ['Tab. Dolo 650mg (Strip of 10)', 'Medicine', 1, 35.00],
                    ['Tab. Azithral 500mg (3 Tabs)', 'Medicine', 1, 120.00],
                    ['Cap. Pan-D (5 Caps)', 'Medicine', 1, 130.00],
                ],
            ],
            [
                'bill_number' => sprintf('INV-%s-0002', $year),
                'appointment' => $createdAppointments[1],
                'patient' => $patients[2],
                'consultation_fee' => 800.00,
                'medicine_charges' => 420.00,
                'other_charges' => 350.00,
                'discount' => 50.00,
                'payment_mode' => 'Card',
                'items' => [
                    ['Consultation — Dr. Senthil Kumaravel', 'Consultation', 1, 800.00],
                    ['12-Lead ECG Screening', 'Lab/Other', 1, 350.00],
                    ['Tab. Telma-H 40mg (15 Tabs)', 'Medicine', 1, 320.00],
                    ['Tab. Ecosprin 75mg (15 Tabs)', 'Medicine', 1, 100.00],
                ],
            ],
            [
                'bill_number' => sprintf('INV-%s-0003', $year),
                'appointment' => $createdAppointments[2],
                'patient' => $patients[7],
                'consultation_fee' => 600.00,
                'medicine_charges' => 240.00,
                'other_charges' => 0.00,
                'discount' => 0.00,
                'payment_mode' => 'Cash',
                'items' => [
                    ['Consultation — Dr. Meenakshi Rajagopal', 'Consultation', 1, 600.00],
                    ['Syp. Ascoril-D Junior 100ml', 'Medicine', 1, 125.00],
                    ['Syp. Montair-LC Kid 60ml', 'Medicine', 1, 115.00],
                ],
            ],
        ];

        foreach ($billsSeed as $b) {
            $total = $b['consultation_fee'] + $b['medicine_charges'] + $b['other_charges'] - $b['discount'];
            $bill = Bill::create([
                'bill_number' => $b['bill_number'],
                'appointment_id' => $b['appointment']->id,
                'patient_id' => $b['patient']->id,
                'consultation_fee' => $b['consultation_fee'],
                'medicine_charges' => $b['medicine_charges'],
                'other_charges' => $b['other_charges'],
                'discount' => $b['discount'],
                'total_amount' => $total,
                'payment_mode' => $b['payment_mode'],
                'payment_status' => 'Paid',
                'billed_at' => now(),
            ]);

            foreach ($b['items'] as $item) {
                BillItem::create([
                    'bill_id' => $bill->id,
                    'description' => $item[0],
                    'category' => $item[1],
                    'quantity' => $item[2],
                    'unit_price' => $item[3],
                    'amount' => $item[2] * $item[3],
                ]);
            }
        }
    }
}
