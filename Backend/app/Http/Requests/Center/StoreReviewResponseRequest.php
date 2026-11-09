<?php

namespace App\Http\Requests\Center;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewResponseRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['response' => ['required', 'string', 'max:5000']]; }
    public function messages(): array { return ['response.required' => 'نص الرد مطلوب.']; }
}
