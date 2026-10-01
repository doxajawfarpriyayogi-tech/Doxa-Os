<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('role.create');
    }

    public function rules(): array
    {
        return [
            'name'          => 'required|string|max:100',
            'slug'          => 'nullable|string|max:100|unique:roles,slug',
            'team_id'       => 'nullable|exists:teams,id',
            'description'   => 'nullable|string|max:1000',
            'status'        => 'required|in:active,inactive',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'The role name is required.',
            'slug.unique'          => 'A role with this slug identifier already exists.',
            'team_id.exists'       => 'The selected team is invalid.',
            'permissions.*.exists' => 'One or more selected permissions are invalid.',
        ];
    }
}
