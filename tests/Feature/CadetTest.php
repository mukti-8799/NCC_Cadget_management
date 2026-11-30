<?php

namespace Tests\Feature;

use App\Models\Cadet;
use App\Models\Unit;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CadetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_cadet_directory_loads_successfully(): void
    {
        $response = $this->get(route('cadets.index'));
        $response->assertStatus(200);
        $response->assertSee('Cadet Roster');
    }

    public function test_cadet_can_be_searched(): void
    {
        $response = $this->get(route('cadets.index', ['search' => 'Aarav']));
        $response->assertStatus(200);
        $response->assertSee('Aarav Sharma');
    }

    public function test_cadet_filter_by_wing(): void
    {
        $response = $this->get(route('cadets.index', ['wing' => 'Navy']));
        $response->assertStatus(200);
        $response->assertSee('Rohan Mehta');
    }

    public function test_cadet_can_be_created_with_valid_data(): void
    {
        $unit = Unit::first();

        $data = [
            'name' => 'Siddharth Dave',
            'roll_number' => 'CAD-TEST-999',
            'enrollment_no' => 'GUJ/24/SDA/99999',
            'unit_id' => $unit->id,
            'wing' => 'Army',
            'category' => 'SD',
            'rank' => 'Cadet',
            'college' => 'Gujarat Arts & Science College',
            'course' => 'B.A. History',
            'year' => 1,
            'date_of_birth' => '2005-01-15',
            'gender' => 'Male',
            'phone' => '9123456789',
            'email' => 'siddharth@example.com',
            'address' => 'Ellisbridge, Ahmedabad, Gujarat',
            'blood_group' => 'O+',
            'ncc_certificate' => 'None',
            'camp_attended' => 'CATC Camp',
            'status' => 'Active',
            'joined_date' => '2025-01-10',
        ];

        $response = $this->post(route('cadets.store'), $data);
        $response->assertRedirect(route('cadets.index'));
        $this->assertDatabaseHas('cadets', [
            'roll_number' => 'CAD-TEST-999',
            'name' => 'Siddharth Dave',
        ]);
    }

    public function test_validation_fails_on_duplicate_roll_number(): void
    {
        $unit = Unit::first();

        $data = [
            'name' => 'Another Cadet',
            'roll_number' => 'CAD-2024-001', // Already exists in seed
            'unit_id' => $unit->id,
            'wing' => 'Army',
            'category' => 'SD',
            'rank' => 'Cadet',
            'college' => 'Some College',
            'year' => 1,
            'date_of_birth' => '2005-01-15',
            'gender' => 'Male',
            'phone' => '9988776655',
            'address' => 'Some Address',
            'ncc_certificate' => 'None',
            'status' => 'Active',
            'joined_date' => '2025-01-10',
        ];

        $response = $this->post(route('cadets.store'), $data);
        $response->assertSessionHasErrors('roll_number');
    }

    public function test_cadet_can_be_updated(): void
    {
        $cadet = Cadet::first();

        $data = [
            'name' => $cadet->name . ' Updated',
            'roll_number' => $cadet->roll_number,
            'enrollment_no' => $cadet->enrollment_no,
            'unit_id' => $cadet->unit_id,
            'wing' => $cadet->wing,
            'category' => $cadet->category,
            'rank' => 'Senior Under Officer',
            'college' => $cadet->college,
            'year' => $cadet->year,
            'date_of_birth' => $cadet->date_of_birth->format('Y-m-d'),
            'gender' => $cadet->gender,
            'phone' => $cadet->phone,
            'address' => $cadet->address,
            'ncc_certificate' => 'C',
            'status' => 'Active',
            'joined_date' => $cadet->joined_date->format('Y-m-d'),
        ];

        $response = $this->put(route('cadets.update', $cadet), $data);
        $response->assertRedirect(route('cadets.index'));
        $this->assertDatabaseHas('cadets', [
            'id' => $cadet->id,
            'rank' => 'Senior Under Officer',
            'ncc_certificate' => 'C',
        ]);
    }

    public function test_cadet_can_be_deleted(): void
    {
        $cadet = Cadet::first();
        $id = $cadet->id;

        $response = $this->delete(route('cadets.destroy', $cadet));
        $response->assertRedirect(route('cadets.index'));
        $this->assertDatabaseMissing('cadets', ['id' => $id]);
    }

    public function test_csv_export_works(): void
    {
        $response = $this->get(route('cadets.export'));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}