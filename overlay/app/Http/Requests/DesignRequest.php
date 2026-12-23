<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DesignRequest extends FormRequest
{
    public const FONTS = ['Inter', 'Arial', 'Georgia', 'Times New Roman', 'Courier New', 'Trebuchet MS'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $color = ['regex:/^#[0-9a-fA-F]{6}$/'];
        $optColor = ['required', 'regex:/^(#[0-9a-fA-F]{6}|none)$/'];
        $coord = ['required', 'numeric', 'between:-3000,5000'];
        $size = ['required', 'numeric', 'between:1,5000'];
        // Chỉ nhận ảnh dạng data URL png, jpeg, webp (không nhận svg)
        $image = fn (string $attribute, mixed $value, \Closure $fail) => $this->isImageData((string) $value) ?: $fail('Ảnh không hợp lệ.');

        return [
            'title' => ['required', 'string', 'max:100'],
            'origin' => ['nullable', 'in:scratch,preset,import'],
            'thumb' => ['nullable', 'string', 'max:120000', $image],
            'doc' => ['required', 'array'],
            'doc.v' => ['required', 'integer', 'in:1'],
            'doc.page.bg' => array_merge(['required'], $color),
            'doc.elements' => ['present', 'array', 'max:80'],
            'doc.elements.*.id' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9_-]+$/'],
            'doc.elements.*.type' => ['required', 'in:text,rect,ellipse,image'],
            'doc.elements.*.name' => ['nullable', 'string', 'max:60'],
            'doc.elements.*.x' => $coord,
            'doc.elements.*.y' => $coord,
            'doc.elements.*.w' => $size,
            'doc.elements.*.h' => $size,
            'doc.elements.*.fill' => $optColor,
            'doc.elements.*.stroke' => $optColor,
            'doc.elements.*.sw' => ['required', 'numeric', 'between:0,60'],
            'doc.elements.*.radius' => ['required', 'numeric', 'between:0,10000'],
            'doc.elements.*.opacity' => ['required', 'numeric', 'between:0,1'],
            'doc.elements.*.text' => ['nullable', 'string', 'max:3000'],
            'doc.elements.*.font' => ['nullable', Rule::in(self::FONTS)],
            'doc.elements.*.size' => ['nullable', 'numeric', 'between:6,600'],
            'doc.elements.*.weight' => ['nullable', 'in:400,500,600,700,800'],
            'doc.elements.*.italic' => ['nullable', 'boolean'],
            'doc.elements.*.align' => ['nullable', 'in:left,center,right'],
            'doc.elements.*.color' => array_merge(['nullable'], $color),
            'doc.elements.*.lh' => ['nullable', 'numeric', 'between:0.8,3'],
            'doc.elements.*.ls' => ['nullable', 'numeric', 'between:-5,40'],
            'doc.elements.*.upper' => ['nullable', 'boolean'],
            'doc.elements.*.src' => ['nullable', 'string', 'max:900000', $image],
            'doc.elements.*.fit' => ['nullable', 'in:cover,contain'],
        ];
    }

    private function isImageData(string $value): bool
    {
        if (! preg_match('#^data:image/(png|jpeg|webp);base64,#', substr($value, 0, 40), $m)) {
            return false;
        }

        return base64_decode(substr($value, strlen($m[0])), true) !== false;
    }
}
