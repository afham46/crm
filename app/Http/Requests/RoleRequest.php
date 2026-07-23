<?php
// app/Http/Requests/RoleRequest.php

namespace App\Http\Requests;
use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function rules(Role $role)
    {
        $id = $role->id;

        return [
            'name' => 'required' . $id,
            'permissions' => 'required|array',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The role name is required.',
            'name.unique' => 'The role name must be unique.',
            'permissions.required' => 'At least one permission is required.',
            'permissions.array' => 'The permissions must be an array.',
        ];
    }
}
