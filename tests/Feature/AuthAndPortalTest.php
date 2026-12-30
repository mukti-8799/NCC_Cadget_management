<?php

namespace Tests\Feature;

use App\Models\Cadet;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('cadets.index'))->assertRedirect(route('login'));
        $this->get(route('user.portal'))->assertRedirect(route('login'));
    }

    public function test_login_page_loads_for_guests(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Sign In to Your Account');
    }

    public function test_admin_can_login_and_access_all_records(): void
    {
        $response = $this->post(route('login.submit'), [
            'email' => 'admin@ncc.gov.in',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('cadets.index'));
        $this->assertAuthenticated();

        $this->get(route('cadets.index'))
            ->assertStatus(200)
            ->assertSee('Aarav Sharma')
            ->assertSee('Pooja Patel');
    }

    public function test_admin_creates_cadet_credentials_and_cadet_can_login_with_them(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $unit = Unit::firstOrFail();

        $this->actingAs($admin)->post(route('cadets.store'), [
            'login_email' => 'new.cadet@example.com',
            'password' => 'nccpass123',
            'password_confirmation' => 'nccpass123',
            'name' => 'Karan Joshi',
            'roll_number' => 'CAD-2026-101',
            'enrollment_no' => 'GUJ/26/SDA/99101',
            'unit_id' => $unit->id,
            'wing' => 'Army',
            'category' => 'SD',
            'rank' => 'Cadet',
            'college' => 'Gujarat University',
            'course' => 'BCA',
            'year' => 1,
            'date_of_birth' => '2006-05-12',
            'gender' => 'Male',
            'phone' => '9876501234',
            'address' => 'Navrangpura, Ahmedabad',
            'blood_group' => 'O+',
            'ncc_certificate' => 'None',
            'status' => 'Active',
            'joined_date' => '2026-08-01',
        ])->assertRedirect(route('cadets.index'));

        $this->post(route('logout'))->assertRedirect(route('login'));

        $loginResponse = $this->post(route('login.submit'), [
            'email' => 'new.cadet@example.com',
            'password' => 'nccpass123',
        ]);

        $loginResponse->assertRedirect(route('user.portal'));
        $this->get(route('user.portal'))
            ->assertStatus(200)
            ->assertSee('Karan Joshi')
            ->assertSee('CAD-2026-101')
            ->assertDontSee('Pooja Patel');
    }

    public function test_invalid_login_shows_error(): void
    {
        $response = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'admin@ncc.gov.in',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_cannot_access_admin_routes(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        $this->actingAs($user)
            ->get(route('cadets.index'))
            ->assertRedirect(route('user.portal'));

        $this->actingAs($user)
            ->get(route('cadets.create'))
            ->assertRedirect(route('user.portal'));

        $this->actingAs($user)
            ->get(route('cadets.export'))
            ->assertRedirect(route('user.portal'));

        $otherCadet = Cadet::where('id', '!=', $user->cadet_id)->firstOrFail();
        $this->actingAs($user)
            ->get(route('cadets.show', $otherCadet))
            ->assertRedirect(route('user.portal'));

        $this->actingAs($user)
            ->getJson(route('cadets.index'))
            ->assertStatus(403);
    }

    public function test_user_certificate_access_respects_passed_out_status(): void
    {
        $activeCadet = Cadet::where('status', 'Active')->firstOrFail();
        $activeUser = $activeCadet->user;

        $this->actingAs($activeUser)
            ->get(route('user.certificate'))
            ->assertRedirect(route('user.portal'))
            ->assertSessionHas('error');

        $passedCadet = Cadet::where('status', 'Passed Out')->firstOrFail();
        $passedUser = $passedCadet->user;

        $this->actingAs($passedUser)
            ->get(route('user.certificate'))
            ->assertStatus(200)
            ->assertSee($passedCadet->name)
            ->assertSee($passedCadet->certificate_number);
    }

    public function test_user_can_change_own_password_and_login_with_new_password(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        // Wrong current password fails
        $this->actingAs($user)
            ->put(route('user.password.update'), [
                'current_password' => 'incorrect',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertSessionHasErrors('current_password');

        // Valid change succeeds
        $this->actingAs($user)
            ->put(route('user.password.update'), [
                'current_password' => 'cadet123',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertRedirect(route('user.portal'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('newpass123', $user->password));

        $this->post(route('logout'));

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'newpass123',
        ])->assertRedirect(route('user.portal'));
    }

    public function test_admin_can_reset_cadet_password(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $cadet = Cadet::with('user')->firstOrFail();

        $this->actingAs($admin)->put(route('cadets.update', $cadet), [
            'login_email' => $cadet->user->email,
            'password' => 'reset999',
            'password_confirmation' => 'reset999',
            'name' => $cadet->name,
            'roll_number' => $cadet->roll_number,
            'enrollment_no' => $cadet->enrollment_no,
            'unit_id' => $cadet->unit_id,
            'wing' => $cadet->wing,
            'category' => $cadet->category,
            'rank' => $cadet->rank,
            'college' => $cadet->college,
            'course' => $cadet->course,
            'year' => $cadet->year,
            'date_of_birth' => $cadet->date_of_birth->format('Y-m-d'),
            'gender' => $cadet->gender,
            'phone' => $cadet->phone,
            'email' => $cadet->email,
            'address' => $cadet->address,
            'blood_group' => $cadet->blood_group,
            'ncc_certificate' => $cadet->ncc_certificate,
            'camp_attended' => $cadet->camp_attended,
            'status' => $cadet->status,
            'joined_date' => $cadet->joined_date->format('Y-m-d'),
        ])->assertRedirect(route('cadets.index'));

        $cadet->user->refresh();
        $this->assertTrue(Hash::check('reset999', $cadet->user->password));
    }
}
