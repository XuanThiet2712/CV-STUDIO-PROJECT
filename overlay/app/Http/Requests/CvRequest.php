<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:100'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'font' => ['required', 'in:Inter,Arial,Georgia'],
            'layout' => ['required', 'in:one,two'],
            'data' => ['required', 'array'],
        ];

        foreach (['name', 'job', 'email', 'phone', 'address', 'summary', 'education', 'experience', 'skills', 'projects', 'certificates'] as $field) {
            $rules["data.$field"] = ['nullable', 'string', 'max:3000'];
        }

        return $rules;
    }
}
