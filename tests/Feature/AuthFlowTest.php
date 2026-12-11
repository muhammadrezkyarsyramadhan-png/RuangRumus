<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_visiting_home_is_sent_to_the_login_page(): void
    {
        $this->get(route('home'))
            ->assertRedirectToRoute('login');
    }

    public function test_login_page_links_to_the_registration_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Belum ada akun?')
            ->assertSee(route('register'), false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee(route('login'), false);
    }

    public function test_registration_creates_a_student_and_starts_a_session(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Murid Baru',
            'email' => 'murid@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirectToRoute('dashboard');

        $user = User::where('email', 'murid@example.test')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'email' => 'murid@example.test',
            'role' => 'student',
        ]);
        $this->assertAuthenticatedAs($user);
    }

    public function test_student_login_redirects_to_the_learning_dashboard(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->get(route('classes.show', 'kelas-x'))
            ->assertRedirectToRoute('login');

        $this->post(route('login'), [
            'email' => $student->email,
            'password' => 'password',
        ])->assertRedirectToRoute('dashboard');

        $this->assertAuthenticatedAs($student);
    }

    public function test_admin_login_shows_the_admin_navigation_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirectToRoute('dashboard');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee('Admin');
    }

    public function test_student_cannot_access_the_admin_panel(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_learning_materials(): void
    {
        $this->get(route('classes.show', 'kelas-x'))
            ->assertRedirectToRoute('login');
    }
}
