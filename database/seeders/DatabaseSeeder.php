<?php

namespace Database\Seeders;

use App\Models\Cadet;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Create Default Admin Account
        User::create([
            'name' => 'NCC Admin Officer',
            'email' => 'admin@ncc.gov.in',
            'password' => 'admin123',
            'role' => 'admin',
            'cadet_id' => null,
        ]);

        // 1. Create Units
        $unitArmy1 = Unit::create([
            'name' => '1st Gujarat Battalion NCC',
            'type' => 'Army',
            'district' => 'Ahmedabad',
            'group_hq' => 'Ahmedabad Group HQ',
            'state' => 'Gujarat',
        ]);

        $unitNavy = Unit::create([
            'name' => '2nd Gujarat Naval Unit NCC',
            'type' => 'Navy',
            'district' => 'Vadodara',
            'group_hq' => 'Vadodara Group HQ',
            'state' => 'Gujarat',
        ]);

        $unitAir = Unit::create([
            'name' => '3rd Gujarat Air Squadron NCC',
            'type' => 'Air Force',
            'district' => 'Rajkot',
            'group_hq' => 'Rajkot Group HQ',
            'state' => 'Gujarat',
        ]);

        $unitArmyGirls = Unit::create([
            'name' => '7th Gujarat Girls Battalion NCC',
            'type' => 'Army',
            'district' => 'Surat',
            'group_hq' => 'Surat Group HQ',
            'state' => 'Gujarat',
        ]);

        // 2. Create Realistic Cadets
        $cadets = [
            [
                'unit_id' => $unitArmy1->id,
                'roll_number' => 'CAD-2024-001',
                'enrollment_no' => 'GUJ/24/SDA/10001',
                'name' => 'Aarav Sharma',
                'date_of_birth' => '2004-05-14',
                'gender' => 'Male',
                'category' => 'SD',
                'rank' => 'Senior Under Officer',
                'wing' => 'Army',
                'college' => 'L.D. College of Engineering, Ahmedabad',
                'course' => 'B.Tech Computer Engineering',
                'year' => 3,
                'phone' => '9876543210',
                'email' => 'aarav.sharma@example.com',
                'address' => 'Navrangpura, Ahmedabad, Gujarat',
                'blood_group' => 'B+',
                'ncc_certificate' => 'B',
                'camp_attended' => 'Republic Day Camp (RDC Delhi), ATC',
                'status' => 'Active',
                'joined_date' => '2023-08-01',
            ],
            [
                'unit_id' => $unitArmyGirls->id,
                'roll_number' => 'CAD-2024-002',
                'enrollment_no' => 'GUJ/24/SWA/10002',
                'name' => 'Pooja Patel',
                'date_of_birth' => '2004-11-22',
                'gender' => 'Female',
                'category' => 'SW',
                'rank' => 'Junior Under Officer',
                'wing' => 'Army',
                'college' => 'SVNIT, Surat',
                'course' => 'B.Tech Electronics & Comm.',
                'year' => 3,
                'phone' => '9823456789',
                'email' => 'pooja.patel@example.com',
                'address' => 'Piplod, Surat, Gujarat',
                'blood_group' => 'O+',
                'ncc_certificate' => 'B',
                'camp_attended' => 'Thal Sainik Camp (TSC Delhi)',
                'status' => 'Active',
                'joined_date' => '2023-08-05',
            ],
            [
                'unit_id' => $unitNavy->id,
                'roll_number' => 'CAD-2024-003',
                'enrollment_no' => 'GUJ/24/SDN/20003',
                'name' => 'Rohan Mehta',
                'date_of_birth' => '2005-02-18',
                'gender' => 'Male',
                'category' => 'SD',
                'rank' => 'Sergeant',
                'wing' => 'Navy',
                'college' => 'Maharaja Sayajirao University (MSU), Baroda',
                'course' => 'B.Sc Physics',
                'year' => 2,
                'phone' => '9712345678',
                'email' => 'rohan.mehta@example.com',
                'address' => 'Fatehgunj, Vadodara, Gujarat',
                'blood_group' => 'A+',
                'ncc_certificate' => 'A',
                'camp_attended' => 'Nau Sainik Camp (NSC Karwar)',
                'status' => 'Active',
                'joined_date' => '2024-07-15',
            ],
            [
                'unit_id' => $unitAir->id,
                'roll_number' => 'CAD-2024-004',
                'enrollment_no' => 'GUJ/24/SDF/30004',
                'name' => 'Vikramsinh Jadeja',
                'date_of_birth' => '2003-09-08',
                'gender' => 'Male',
                'category' => 'SD',
                'rank' => 'Company Sergeant Major',
                'wing' => 'Air Force',
                'college' => 'Marwadi University, Rajkot',
                'course' => 'B.Tech Aeronautical Engg',
                'year' => 4,
                'phone' => '9909012345',
                'email' => 'vikram.jadeja@example.com',
                'address' => 'Kalawad Road, Rajkot, Gujarat',
                'blood_group' => 'AB+',
                'ncc_certificate' => 'C',
                'camp_attended' => 'Vayu Sainik Camp (VSC Jodhpur), ATC',
                'status' => 'Passed Out',
                'joined_date' => '2021-08-10',
            ],
            [
                'unit_id' => $unitArmy1->id,
                'roll_number' => 'CAD-2024-005',
                'enrollment_no' => 'GUJ/24/SDA/10005',
                'name' => 'Devendra Solanki',
                'date_of_birth' => '2005-07-30',
                'gender' => 'Male',
                'category' => 'SD',
                'rank' => 'Corporal',
                'wing' => 'Army',
                'college' => 'St. Xavier\'s College, Ahmedabad',
                'course' => 'B.A. Political Science',
                'year' => 2,
                'phone' => '9898011223',
                'email' => 'devendra.solanki@example.com',
                'address' => 'Vastrapur, Ahmedabad, Gujarat',
                'blood_group' => 'O-',
                'ncc_certificate' => 'A',
                'camp_attended' => 'Annual Training Camp (ATC Gandhinagar)',
                'status' => 'Active',
                'joined_date' => '2024-08-01',
            ],
            [
                'unit_id' => $unitArmyGirls->id,
                'roll_number' => 'CAD-2024-006',
                'enrollment_no' => 'GUJ/24/SWA/10006',
                'name' => 'Ananya Desai',
                'date_of_birth' => '2005-04-12',
                'gender' => 'Female',
                'category' => 'SW',
                'rank' => 'Lance Corporal',
                'wing' => 'Army',
                'college' => 'Government Arts & Science College, Surat',
                'course' => 'B.Sc Chemistry',
                'year' => 2,
                'phone' => '9727099887',
                'email' => 'ananya.desai@example.com',
                'address' => 'Adajan, Surat, Gujarat',
                'blood_group' => 'B+',
                'ncc_certificate' => 'A',
                'camp_attended' => 'Combined Annual Training Camp (CATC)',
                'status' => 'Active',
                'joined_date' => '2024-08-01',
            ],
            [
                'unit_id' => $unitNavy->id,
                'roll_number' => 'CAD-2024-007',
                'enrollment_no' => 'GUJ/24/SDA/20007',
                'name' => 'Hardik Vaghela',
                'date_of_birth' => '2004-10-05',
                'gender' => 'Male',
                'category' => 'SD',
                'rank' => 'Cadet',
                'wing' => 'Navy',
                'college' => 'Parul University, Vadodara',
                'course' => 'B.Tech Mechanical Engg',
                'year' => 1,
                'phone' => '9638527410',
                'email' => 'hardik.vaghela@example.com',
                'address' => 'Waghodia Road, Vadodara, Gujarat',
                'blood_group' => 'A+',
                'ncc_certificate' => 'None',
                'camp_attended' => 'Local Sea Training Camp',
                'status' => 'Active',
                'joined_date' => '2025-08-10',
            ],
            [
                'unit_id' => $unitAir->id,
                'roll_number' => 'CAD-2024-008',
                'enrollment_no' => 'GUJ/24/SDF/30008',
                'name' => 'Priya Trivedi',
                'date_of_birth' => '2004-03-25',
                'gender' => 'Female',
                'category' => 'SW',
                'rank' => 'Sergeant',
                'wing' => 'Air Force',
                'college' => 'Saurashtra University, Rajkot',
                'course' => 'B.Com',
                'year' => 3,
                'phone' => '9426812345',
                'email' => 'priya.trivedi@example.com',
                'address' => 'University Road, Rajkot, Gujarat',
                'blood_group' => 'O+',
                'ncc_certificate' => 'B',
                'camp_attended' => 'National Integration Camp (NIC Delhi)',
                'status' => 'Active',
                'joined_date' => '2023-08-01',
            ],
            [
                'unit_id' => $unitArmy1->id,
                'roll_number' => 'CAD-2024-009',
                'enrollment_no' => 'GUJ/24/SDA/10009',
                'name' => 'Jayesh Prajapati',
                'date_of_birth' => '2003-12-19',
                'gender' => 'Male',
                'category' => 'SD',
                'rank' => 'Cadet',
                'wing' => 'Army',
                'college' => 'Gujarat University, Ahmedabad',
                'course' => 'B.Com Accounting',
                'year' => 3,
                'phone' => '9879054321',
                'email' => 'jayesh.p@example.com',
                'address' => 'Chandkheda, Ahmedabad, Gujarat',
                'blood_group' => 'B-',
                'ncc_certificate' => 'A',
                'camp_attended' => 'Basic Leadership Camp (BLC)',
                'status' => 'Inactive',
                'joined_date' => '2023-08-01',
            ],
            [
                'unit_id' => $unitNavy->id,
                'roll_number' => 'CAD-2024-010',
                'enrollment_no' => 'GUJ/24/SDN/20010',
                'name' => 'Nidhi Panchal',
                'date_of_birth' => '2005-06-11',
                'gender' => 'Female',
                'category' => 'SW',
                'rank' => 'Corporal',
                'wing' => 'Navy',
                'college' => 'MSU Baroda - Faculty of Science',
                'course' => 'B.Sc Mathematics',
                'year' => 2,
                'phone' => '9974512345',
                'email' => 'nidhi.panchal@example.com',
                'address' => 'Sayajigunj, Vadodara, Gujarat',
                'blood_group' => 'AB-',
                'ncc_certificate' => 'A',
                'camp_attended' => 'Ship Attachment Camp (Mumbai)',
                'status' => 'Active',
                'joined_date' => '2024-08-01',
            ],
        ];

        foreach ($cadets as $data) {
            $cadet = Cadet::create($data);

            // Create linked User login account for each cadet
            if (! empty($cadet->email)) {
                User::create([
                    'name' => $cadet->name,
                    'email' => $cadet->email,
                    'password' => 'cadet123',
                    'role' => 'user',
                    'cadet_id' => $cadet->id,
                ]);
            }
        }
    }
}
