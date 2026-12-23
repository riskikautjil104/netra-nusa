<?php

namespace App\Http\Requests\Admin\Organization;

use App\Models\Position;
use Illuminate\Foundation\Http\FormRequest;

class StorePositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Position::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'level' => ['required', 'integer', 'min:1', 'max:20'],
            'responsibility' => ['nullable', 'string', 'max:500'],
        ];
    }
}
