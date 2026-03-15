<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Exam;
use App\Models\Result;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ResultPublishingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['status' => 'active']);
        $this->admin->assignRole('super-admin');
    }

    public function test_admin_can_view_results_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.results.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_result_review(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.results.review'));
        $response->assertStatus(200);
    }

    public function test_teacher_cannot_publish_results(): void
    {
        $teacher = User::factory()->create(['status' => 'active']);
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->post(route('admin.results.generate'));
        $response->assertForbidden();
    }
}
