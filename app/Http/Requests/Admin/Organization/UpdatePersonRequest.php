<?php

namespace App\Http\Requests\Admin\Organization;

use App\Models\Person;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Person|null $person */
        $person = $this->route('person');

        return $person !== null && ($this->user()?->can('update', $person) ?? false);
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
        ];
    }
}
