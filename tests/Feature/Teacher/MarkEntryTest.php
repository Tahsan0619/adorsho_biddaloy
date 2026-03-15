<?php

namespace Tests\Feature\Teacher;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MarkEntryTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->teacher = User::factory()->create(['status' => 'active']);
        $this->teacher->assignRole('teacher');
    }

    public function test_teacher_can_view_mark_entry_page(): void
    {
        $response = $this->actingAs($this->teacher)->get(route('teacher.marks.index'));
        $response->assertStatus(200);
    }

    public function test_student_cannot_access_mark_entry(): void
    {
        $student = User::factory()->create(['status' => 'active']);
        $student->assignRole('student');

        $response = $this->actingAs($student)->get(route('teacher.marks.index'));
        $response->assertForbidden();
    }
}
