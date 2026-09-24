<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrganizationMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role' => [
                'required',
                Rule::in(['admin', 'editor']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'صلاحية العضو مطلوبة.',
            'role.in' => 'صلاحية العضو غير صحيحة.',
        ];
    }
}
