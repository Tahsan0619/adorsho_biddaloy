<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['status' => 'active']);
        $this->admin->assignRole('super-admin');
    }

    public function test_admin_can_view_student_list(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.students.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_student_create_form(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.students.create'));
        $response->assertStatus(200);
    }

    public function test_teacher_cannot_access_admin_student_list(): void
    {
        $teacher = User::factory()->create(['status' => 'active']);
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->get(route('admin.students.index'));
        $response->assertForbidden();
    }

    public function test_student_cannot_access_admin_routes(): void
    {
        $student = User::factory()->create(['status' => 'active']);
        $student->assignRole('student');

        $response = $this->actingAs($student)->get(route('admin.students.index'));
        $response->assertForbidden();
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get(route('admin.students.index'));
        $response->assertRedirect(route('login'));
    }
}
