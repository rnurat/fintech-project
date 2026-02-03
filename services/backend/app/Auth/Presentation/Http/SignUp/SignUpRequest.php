<?php

namespace App\Auth\Presentation\Http\SignUp;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class SignUpRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'firstName'  => ['required', 'string'],
            'lastName'   => ['required', 'string'],
            'middleName' => ['required', 'string'],
            'email'      => ['required', 'email'],
            'password'   => ['required', Password::default()],
        ];
    }
}
