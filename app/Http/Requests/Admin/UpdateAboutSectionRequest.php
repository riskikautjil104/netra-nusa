<?php

namespace App\Http\Requests\Admin;

use App\Models\AboutSection;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var AboutSection|null $about */
        $about = $this->route('about');

        return $about !== null && ($this->user()?->can('update', $about) ?? false);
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
