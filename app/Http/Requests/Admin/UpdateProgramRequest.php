<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProgramStatus;
use App\Models\Program;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Program|null $program */
        $program = $this->route('program');

        return $program !== null && ($this->user()?->can('update', $program) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::enum(ProgramStatus::class)],
            'location' => ['nullable', 'string', 'max:150'],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
            'summary' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'objectives' => ['nullable', 'string', 'max:2000'],
            'featured_media_id' => ['nullable', 'integer', 'exists:media_assets,id'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
