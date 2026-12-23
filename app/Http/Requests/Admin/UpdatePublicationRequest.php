<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContentStatus;
use App\Models\Publication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Publication|null $publication */
        $publication = $this->route('publication');

        return $publication !== null && ($this->user()?->can('update', $publication) ?? false);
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
            'type' => ['required', 'string', Rule::in(Publication::TYPES)],
            'year' => ['required', 'integer', 'min:1990', 'max:2100'],
            'authors' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'language' => ['required', 'string', 'max:40'],
            'file_media_id' => [$publishing ? 'required' : 'nullable', 'integer', 'exists:media_assets,id'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media_assets,id'],
            'identifier' => ['nullable', 'string', 'max:120'],
            'license' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'string', Rule::in([ContentStatus::Draft->value, ContentStatus::Published->value, ContentStatus::Archived->value])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file_media_id.required' => 'Publikasi tidak dapat diterbitkan tanpa dokumen PDF.',
        ];
    }
}
