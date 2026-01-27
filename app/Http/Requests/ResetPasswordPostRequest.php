<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "email" => "required|email",
            "code" => ["required", "regex:/^[0-9]{6}$/"],
            "password" => ["required", "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/", "min:8", "max:120"],
        ];
    }

    public function messages()
    {
        return [
            "email.required" => "Email is required",
            "email.email" => "Email is required",
            "password.required" => "Password is required",
            "password.min" => "Password must be at least 8 characters",
            "password.max" => "password is very long",
            "password.regex" => "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character(@,$, !, %, *,?, &)",
            "code.required" => "code is required",
            "code.regex" => "invalid code"
        ];
    }
}
