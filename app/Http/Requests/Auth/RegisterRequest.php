<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class RegisterRequest extends FormRequest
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
            'username' => 'required|string|unique:users',
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|min:8|unique:users',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&\/]).+$/'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
    public function messages(): array
    {
        return [
            'username.required' => __('validation.username_required'),
            'username.string' => __('validation.username_string'),
            'username.unique' => __('validation.username_unique'),

            'name.required' => __('validation.name_required'),
            'name.string' => __('validation.name_string'),

            'email.required' => __('validation.email_required'),
            'email.email' => __('validation.email_email'),
            'email.unique' => __('validation.email_unique'),

            'mobile.required' => __('validation.mobile_required'),
            'mobile.min' => __('validation.mobile_min'),
            'mobile.unique' => __('validation.mobile_unique'),

            'password.required' => __('validation.password_required'),
            'password.string' => __('validation.password_string'),
            'password.min' => __('validation.password_min'),
            'password.regex' => __('validation.password_complex'),

            'image.image' => __('validation.image_image'),
            'image.mimes' => __('validation.image_mimes'),
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            error(__('validation.Validation failed'), $validator->errors()->toArray(), 422)
        );
    }
}
