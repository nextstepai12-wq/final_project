<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InviteOrganizationMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

public function rules(): array
{
    return [
        'name' => [
            'required',
            'string',
            'max:255',
        ],

        'email' => [
            'required',
            'email',
            'max:255',
        ],

        'role' => [
            'required',
            Rule::in(['admin', 'editor']),
        ],
    ];
}
    public function messages(): array
    {
        return [
            'name.required' => 'اسم العضو مطلوب.',
            'name.string' => 'اسم العضو غير صالح.',
            'name.max' => 'اسم العضو طويل جدًا.',

            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'email.max' => 'البريد الإلكتروني طويل جدًا.',

            'role.required' => 'صلاحية العضو مطلوبة.',
            'role.in' => 'صلاحية العضو غير صحيحة.',
        ];
    }
}
