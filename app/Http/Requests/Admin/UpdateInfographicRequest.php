<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use App\Models\Infographic;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInfographicRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Infographic|null $infographic */
        $infographic = $this->route('infographic');

        return $infographic !== null && ($this->user()?->can('update', $infographic) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $publishing = $this->input('status') === ContentStatus::Published->value;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', Rule::in(Infographic::CATEGORIES)],
            'summary' => ['nullable', 'string', 'max:1000'],
            'media_id' => [$publishing ? 'required' : 'nullable', 'integer', 'exists:media_assets,id'],
            'alt_text' => ['required', 'string', 'max:255'],
            'data_period' => [$publishing ? 'required' : 'nullable', 'string', 'max:120'],
            'source_name' => [$publishing ? 'required' : 'nullable', 'string', 'max:255'],
            'source_url' => ['nullable', 'url:http,https', 'max:500'],
            'methodology_note' => ['nullable', 'string', 'max:2000'],
            'creator_credit' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::in([ContentStatus::Draft->value, ContentStatus::Published->value, ContentStatus::Archived->value])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'media_id.required' => 'Infografis tidak dapat diterbitkan tanpa gambar infografis.',
            'data_period.required' => 'Infografis tidak dapat diterbitkan tanpa periode data.',
            'source_name.required' => 'Infografis tidak dapat diterbitkan tanpa sumber data.',
        ];
    }
}
