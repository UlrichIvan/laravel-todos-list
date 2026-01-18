<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignupPostRequest extends FormRequest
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
            "password" => ["required", "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/", "min:8", "max:120"],
            "confirm_password" => "confirmed:password",
            "name" => ["required", "max:120", "min:3", "regex:/^[\pL\s]+$/u"]
        ];
    }
    public function messages()
    {
        return [
            "email.required" => "Email is required",
            "password.required" => "Password is required",
            "password.min" => "Password must be at least 8 characters long",
            "password.max" => "password is very long",
            "password.regex" => "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character(@,$, !, %, *,?, &)",
            "confirm_password.confirmed" => "Passwords do not match",
            "name.required" => "Name is required",
            "name.max" => "Name is too long",
            "name.min" => "Name is too short",
            "name.regex" => "Name must contain only letters and spaces"
        ];
    }
}
