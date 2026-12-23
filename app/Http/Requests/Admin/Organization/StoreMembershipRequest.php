<?php

namespace App\Http\Requests\Admin\Organization;

use App\Models\OrganizationMembership;
use Illuminate\Foundation\Http\FormRequest;

class StoreMembershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', OrganizationMembership::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'period_id' => ['required', 'integer', 'exists:organization_periods,id'],
            'unit_id' => ['nullable', 'integer', 'exists:organization_units,id'],
            'position_id' => ['required', 'integer', 'exists:positions,id'],
            'person_id' => ['required', 'integer', 'exists:people,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
