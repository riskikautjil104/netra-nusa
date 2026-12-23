<?php

namespace App\Http\Requests\Admin;

use App\Enums\MediaConsentStatus;
use App\Models\MediaAsset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var MediaAsset|null $mediaAsset */
        $mediaAsset = $this->route('media');

        return $mediaAsset !== null && ($this->user()?->can('update', $mediaAsset) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alt_text' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'credit' => ['required', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'license' => ['nullable', 'string', 'max:100'],
            'consent_status' => ['required', 'string', Rule::enum(MediaConsentStatus::class)],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
