<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

     public function rules(): array
        {
            return [
                'email' => 'required|email',
                'password' => 'required',
            ];
        }
        public function messages(): array
        {
            return [
                'email.required' => __('validation.email_required'),
                'email.email' => __('validation.email_email'),
                'password.required' => __('validation.password_required'),
            ];
        }
        protected function failedValidation(Validator $validator)
        {
            throw new HttpResponseException(
                error(__('validation.Validation failed'), $validator->errors()->toArray(), 422)
            );
        }
}
