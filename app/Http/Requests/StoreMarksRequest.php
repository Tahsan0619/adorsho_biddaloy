<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMarksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'exam_id' => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array|min:1',
            'marks.*.student_id' => 'required|exists:students,id',
            'marks.*.marks_obtained' => 'required_without:marks.*.is_absent|numeric|min:0|max:100',
            'marks.*.is_absent' => 'boolean',
            'marks.*.remarks' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'marks.*.marks_obtained.required_without' => 'নম্বর প্রদান করুন অথবা অনুপস্থিত হিসেবে চিহ্নিত করুন',
            'marks.*.marks_obtained.max' => 'নম্বর পূর্ণমানের বেশি হতে পারবে না',
        ];
    }
}
