<?php

namespace App\Http\Requests\Center;

use Illuminate\Foundation\Http\FormRequest;

class ApproveCertificateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return []; }
}
