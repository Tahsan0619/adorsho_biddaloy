<?php

namespace Tests\Feature\Admission;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\ClassRoom;
use App\Models\AcademicYear;

class ApplicationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admission_form_page_is_accessible(): void
    {
        $response = $this->get(route('public.admission'));
        $response->assertStatus(200);
    }

    public function test_admission_status_page_is_accessible(): void
    {
        $response = $this->get(route('public.admission.status'));
        $response->assertStatus(200);
    }

    public function test_admission_form_requires_mandatory_fields(): void
    {
        $response = $this->post(route('public.admission.store'), []);
        $response->assertSessionHasErrors(['full_name', 'date_of_birth', 'gender', 'father_name', 'mother_name', 'guardian_phone']);
    }

    public function test_admission_validates_phone_format(): void
    {
        $response = $this->post(route('public.admission.store'), [
            'guardian_phone' => '12345',
        ]);

        $response->assertSessionHasErrors('guardian_phone');
    }

    public function test_public_result_check_page_is_accessible(): void
    {
        $response = $this->get(route('public.result-check'));
        $response->assertStatus(200);
    }

    public function test_contact_page_is_accessible(): void
    {
        $response = $this->get(route('public.contact'));
        $response->assertStatus(200);
    }

    public function test_contact_form_submission(): void
    {
        $response = $this->post(route('public.contact.store'), [
            'name' => 'Test Sender',
            'email' => 'test@example.com',
            'subject' => 'Test Subject',
            'message' => 'This is a test message for the school.',
        ]);

        $response->assertRedirect(route('public.contact'));
        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com']);
    }
}
