<?php

namespace App\Http\Requests\Post;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

use function App\Helper\error;

class UpdatePostRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2048',
            'contact_phone' => 'required|string|max:20',
            'images' => 'sometimes|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('post.title_required'),
            'title.max' => __('post.title_max'),
            'description.required' => __('post.description_required'),
            'description.max' => __('post.description_max'),
            'contact_phone.required' => __('post.phone_required'),
            'contact_phone.max' => __('post.phone_max'),
            'images.array' => __('post.images_array'),
            'images.*.image' => __('post.image_invalid'),
            'images.*.mimes' => __('post.image_mimes'),
            'images.*.max' => __('post.image_max'),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            error(__('validation.Validation failed'), $validator->errors()->toArray(), 422)
        );
    }
}
