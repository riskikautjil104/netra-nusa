<?php

namespace App\Http\Requests\Admin\Organization;

use App\Models\Person;
use Illuminate\Foundation\Http\FormRequest;

class StorePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Person::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'photo_media_id' => ['nullable', 'integer', 'exists:media_assets,id'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'has_consent' => ['nullable', 'boolean'],
        ];
    }
}
