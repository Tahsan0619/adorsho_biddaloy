<?php

namespace Tests\Feature\Student;

use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ResultViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_own_results(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('student');

        $response = $this->actingAs($user)->get(route('student.results.index'));
        $response->assertStatus(200);
    }

    public function test_guardian_cannot_access_student_result_route(): void
    {
        $guardian = User::factory()->create(['status' => 'active']);
        $guardian->assignRole('guardian');

        $response = $this->actingAs($guardian)->get(route('student.results.index'));
        $response->assertForbidden();
    }

    public function test_unauthenticated_user_cannot_view_results(): void
    {
        $response = $this->get(route('student.results.index'));
        $response->assertRedirect(route('login'));
    }
}
