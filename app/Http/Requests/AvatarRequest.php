<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class AvatarRequest extends FormRequest
{
    public const COMPANIES = ["internal", "google"];
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
    {
        return $request->user()->company === self::COMPANIES[0];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "avatar" => [
                'required',
                'image',
                'mimes:jpg,png',
                'max:2048',
            ],
        ];
    }
    public function messages()
    {
        return [
            "required" => "avatar file is required.",
            "image" => "file must be an image.",
            "mimes" => "image must be type png or jpg.",
            "max" => "max size of image must be 2Mo."
        ];
    }
}
