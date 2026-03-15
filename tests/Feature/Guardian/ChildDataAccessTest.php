<?php

namespace Tests\Feature\Guardian;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ChildDataAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guardian_can_access_dashboard(): void
    {
        $guardian = User::factory()->create(['status' => 'active']);
        $guardian->assignRole('guardian');

        $response = $this->actingAs($guardian)->get(route('guardian.dashboard'));
        $response->assertStatus(200);
    }

    public function test_student_cannot_access_guardian_dashboard(): void
    {
        $student = User::factory()->create(['status' => 'active']);
        $student->assignRole('student');

        $response = $this->actingAs($student)->get(route('guardian.dashboard'));
        $response->assertForbidden();
    }

    public function test_guardian_can_view_notices(): void
    {
        $guardian = User::factory()->create(['status' => 'active']);
        $guardian->assignRole('guardian');

        $response = $this->actingAs($guardian)->get(route('guardian.notices.index'));
        $response->assertStatus(200);
    }
}
