<?php

namespace Tests\Feature;

use App\Models\EditorialCalendarSetting;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminCalendarTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $userRole = Role::firstOrCreate(['slug' => 'client'], ['name' => 'Cliente']);
        $this->regularUser = User::factory()->create([
            'role_id' => $userRole->id,
        ]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.calendar.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_users_receive_forbidden(): void
    {
        $this->actingAs($this->regularUser)
            ->get(route('admin.calendar.index'))
            ->assertForbidden();

        $this->actingAs($this->regularUser)
            ->patch(route('admin.calendar.update'), [
                'year' => 2028,
                'people_count' => 8,
            ])
            ->assertForbidden();
    }

    public function test_super_admin_can_view_calendar_with_persisted_settings(): void
    {
        EditorialCalendarSetting::create([
            'year' => 2027,
            'people_count' => 10,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.calendar.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Calendar/Index')
                ->where('settings.year', 2027)
                ->where('settings.people_count', 10)
            );
    }

    public function test_super_admin_can_update_year_and_people_count_in_database(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.calendar.update'), [
                'year' => 2028,
                'people_count' => 14,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('editorial_calendar_settings', [
            'year' => 2028,
            'people_count' => 14,
        ]);
    }

    public function test_validation_rejects_out_of_range_values(): void
    {
        $this->actingAs($this->admin)
            ->patch(route('admin.calendar.update'), [
                'year' => 1999,
                'people_count' => 25,
            ])
            ->assertSessionHasErrors(['year', 'people_count']);
    }

    public function test_super_admin_can_export_calendar_as_tabloid_pdf(): void
    {
        EditorialCalendarSetting::create([
            'year' => 2027,
            'people_count' => 10,
        ]);

        $this->actingAs($this->regularUser)
            ->get(route('admin.calendar.pdf'))
            ->assertForbidden();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.calendar.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_super_admin_can_export_5cm_badges_as_letter_pdf(): void
    {
        EditorialCalendarSetting::create([
            'year' => 2027,
            'people_count' => 10,
        ]);

        $this->actingAs($this->regularUser)
            ->get(route('admin.calendar.badges-pdf'))
            ->assertForbidden();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.calendar.badges-pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
