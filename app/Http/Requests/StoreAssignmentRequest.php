<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'class_id' => 'required|exists:class_rooms,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'deadline' => 'required|date|after:today',
            'total_marks' => 'required|integer|min:1|max:100',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,zip|max:10240',
        ];
    }
}
