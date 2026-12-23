<?php

namespace App\Http\Requests\Admin;

use App\Models\Partner;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Partner|null $partner */
        $partner = $this->route('partner');

        return $partner !== null && ($this->user()?->can('update', $partner) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'logo_media_id' => ['nullable', 'integer', 'exists:media_assets,id'],
            'website_url' => ['nullable', 'url:http,https', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_approved' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
