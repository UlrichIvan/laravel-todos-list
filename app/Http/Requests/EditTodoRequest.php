<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class EditTodoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = Auth::user();
        return $user->email_verified;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "title" => "required|max:255|string",
            "content" => "nullable|string",
            "expired_at" => "required|date",
            "done" => "boolean",
        ];
    }

    public function messages()
    {
        return [
            "title.required" => "title is required",
            "title.max" => "length of title is too long",
            "expired_at.date" => "this field must be a valid date",
            "expired_at.required" => "Expired date is is required",
            "done.boolean" => "invalid statut of todo"
        ];
    }

    protected function prepareForValidation()
    {
        return $this->merge(["done" => $this->boolean("done")]);
    }
}
