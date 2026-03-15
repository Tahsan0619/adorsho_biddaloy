<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['nullable', 'regex:/^01[3-9]\d{8}$/'],
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ];
    }
}
