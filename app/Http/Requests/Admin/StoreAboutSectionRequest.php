<?php

namespace App\Http\Requests\Admin;

use App\Models\AboutSection;
use Illuminate\Foundation\Http\FormRequest;

class StoreAboutSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', AboutSection::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'body' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
