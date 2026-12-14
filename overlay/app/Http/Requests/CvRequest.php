<?php

namespace App\Http\Requests;

use App\Models\Template;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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

        $allowed = Template::availableFor($this->user()->id)->pluck('id')
            ->push($this->route('cv')?->template_id)->filter()->all();
        $rules['template_id'] = ['nullable', Rule::in($allowed)];

        foreach (['name', 'job', 'email', 'phone', 'address', 'summary', 'education', 'experience', 'skills', 'projects', 'certificates'] as $field) {
            $rules["data.$field"] = ['nullable', 'string', 'max:3000'];
        }

        // Ảnh đã được trình duyệt thu nhỏ thành JPEG trước khi gửi
        $rules['data.photo'] = ['nullable', 'string', 'max:300000', 'regex:#^data:image/jpeg;base64,[A-Za-z0-9+/=]+$#'];

        return $rules;
    }
}
