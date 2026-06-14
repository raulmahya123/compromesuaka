<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_newsletter_subscription_is_stored(): void
    {
        $this->post('/newsletter', [
            'email' => 'sunset@example.com',
            'source' => 'footer',
        ])->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'sunset@example.com',
            'source' => 'footer',
        ]);
    }

    public function test_contact_lead_is_stored(): void
    {
        $this->post('/contact', [
            'name' => 'Made',
            'email' => 'made@example.com',
            'phone' => '+628123456789',
            'subject' => 'Reservasi',
            'message' => 'Booking table untuk empat orang.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_leads', [
            'email' => 'made@example.com',
            'subject' => 'Reservasi',
        ]);
    }

    public function test_cms_login_redirects_to_dashboard(): void
    {
        User::create([
            'name' => 'Demo Admin',
            'email' => 'admin@mesuaka.test',
            'password' => Hash::make('password'),
        ]);

        $this->post('/login', [
            'email' => 'admin@mesuaka.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $user = User::create([
            'name' => 'Demo Admin',
            'email' => 'dashboard@mesuaka.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('data-dashboard-shell', false)
            ->assertSee('Overview')
            ->assertSee('Brand Content')
            ->assertSee('Contact Leads');
    }

    public function test_dashboard_tab_query_renders_requested_panel(): void
    {
        $user = User::create([
            'name' => 'Demo Admin',
            'email' => 'tabs@mesuaka.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($user)
            ->get('/dashboard?tab=packages')
            ->assertOk()
            ->assertSee('Package List')
            ->assertSee('Add Package')
            ->assertDontSee('window.location.hash');
    }
}
