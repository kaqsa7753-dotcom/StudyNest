<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudyNestDay2AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_as_student_and_password_is_hashed(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'student.new@studynest.test',
            'role' => 'student',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'student.new@studynest.test')->firstOrFail();
        $this->assertSame('student', $user->role);
        $this->assertNotSame('Password123!', $user->password);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_registration_rejects_duplicate_email_invalid_email_and_admin_role(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@studynest.test',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
        ]);

        $duplicate = $this->post('/register', [
            'name' => 'Another User',
            'email' => 'existing@studynest.test',
            'role' => 'student',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $duplicate->assertSessionHasErrors('email');

        $invalidEmail = $this->post('/register', [
            'name' => 'Bad Email',
            'email' => 'not-an-email',
            'role' => 'student',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $invalidEmail->assertSessionHasErrors('email');

        $adminAttempt = $this->post('/register', [
            'name' => 'Sneaky Admin',
            'email' => 'sneaky@studynest.test',
            'role' => 'admin',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $adminAttempt->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'sneaky@studynest.test']);
    }

    public function test_user_can_login_and_session_persists_across_requests(): void
    {
        $user = User::create([
            'name' => 'Aisha Rahman',
            'email' => 'aisha.login@studynest.test',
            'password' => Hash::make('StudyNest#2026'),
            'role' => 'student',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'StudyNest#2026',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $dashboard = $this->get('/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Aisha Rahman');
        $dashboard->assertSee('My Learning');
    }

    public function test_invalid_login_shows_generic_error_message(): void
    {
        $user = User::create([
            'name' => 'Aisha Rahman',
            'email' => 'aisha.fail@studynest.test',
            'password' => Hash::make('StudyNest#2026'),
            'role' => 'student',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'WrongPassword!',
        ]);

        $response->assertSessionHasErrors(['email' => 'Invalid email or password']);
        $this->assertGuest();
    }

    public function test_logout_invalidates_session_and_sets_no_cache_headers(): void
    {
        $user = User::create([
            'name' => 'Aisha Rahman',
            'email' => 'aisha.logout@studynest.test',
            'password' => Hash::make('StudyNest#2026'),
            'role' => 'student',
        ]);

        $this->actingAs($user);

        $dashboard = $this->get('/dashboard');
        $dashboard->assertHeader('Pragma', 'no-cache');

        $logout = $this->post('/logout');
        $logout->assertRedirect('/');
        $this->assertGuest();

        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/instructor/courses')->assertRedirect('/login');
        $this->get('/student/learning')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_role_based_access_control_enforces_direct_url_restrictions(): void
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'rbac.student@studynest.test',
            'password' => Hash::make('StudyNest#2026'),
            'role' => 'student',
        ]);

        $instructor = User::create([
            'name' => 'Instructor User',
            'email' => 'rbac.instructor@studynest.test',
            'password' => Hash::make('StudyNest#2026'),
            'role' => 'instructor',
        ]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'rbac.admin@studynest.test',
            'password' => Hash::make('StudyNest#2026'),
            'role' => 'admin',
        ]);

        $this->actingAs($student)->get('/student/learning')->assertStatus(200);
        $this->actingAs($student)->get('/instructor/courses')->assertStatus(403);
        $this->actingAs($student)->get('/admin')->assertStatus(403);

        $this->actingAs($instructor)->get('/instructor/courses')->assertStatus(200);
        $this->actingAs($instructor)->get('/student/learning')->assertStatus(403);
        $this->actingAs($instructor)->get('/admin')->assertStatus(403);

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/instructor/courses')->assertStatus(200);
        $this->actingAs($admin)->get('/student/learning')->assertStatus(200);
    }

    public function test_five_failed_login_attempts_trigger_fifteen_minute_lockout(): void
    {
        $user = User::create([
            'name' => 'Locked User',
            'email' => 'locked@studynest.test',
            'password' => Hash::make('StudyNest#2026'),
            'role' => 'student',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'WrongPassword!',
            ])->assertSessionHasErrors(['email' => 'Invalid email or password']);
        }

        $lockedResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'StudyNest#2026',
        ]);

        $lockedResponse->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Too many login attempts',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }
}
