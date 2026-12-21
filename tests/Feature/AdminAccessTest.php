<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['/admin/dashboard'],
            'appointments' => ['/admin/appointments'],
            'clients' => ['/admin/clients'],
            'vehicles' => ['/admin/vehicles'],
            'prospects' => ['/admin/prospects'],
            'contacts' => ['/admin/contacts'],
            'settings' => ['/admin/settings'],
        ];
    }

    /**
     * @dataProvider adminPages
     */
    public function test_guests_are_sent_to_the_login_page(string $path): void
    {
        $this->get($path)->assertRedirect('/login');
    }

    public function test_guests_cannot_change_settings(): void
    {
        $this->post('/admin/settings', ['site_name' => 'Hacked'])->assertRedirect('/login');
    }

    public function test_guests_cannot_list_a_clients_vehicles(): void
    {
        $this->get('/admin/clients/1/vehicles')->assertRedirect('/login');
    }

    public function test_signed_in_staff_can_open_the_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertOk();
    }
}
