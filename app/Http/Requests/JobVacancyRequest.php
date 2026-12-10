<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class JobVacancyRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'description' => 'required|string|max:255',

            'company_id' => 'required|string|max:255',
            'job_category_id' => 'required|string|max:255',

        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'title.string' => 'The title must be a string.',
            'title.max' => 'The title may not be greater than 255 characters.',

            'type.required' => 'The type field is required.',
            'type.max' => 'The type may not be greater than 255 characters.',
            'type.string' => 'The type must be a string.',

            'location.required' => 'The location field is required.',
            'location.string' => 'The location must be a string.',
            'location.max' => 'The location may not be greater than 255 characters.',

            'salary.required' => 'The salary field is required.',
            'salary.max' => 'The salary may not be greater than 255 characters.',
            'salary.numeric' => 'The salary must be a number.',
            'salary.min' => 'The salary must be at least 1.',

            'description.required' => 'The description field is required.',
            'description.string' => 'The description must be a string.',
            'description.max' => 'The description may not be greater than 255 characters.',

            'company_id.required' => 'The company ID field is required.',
            'company_id.string' => 'The company ID must be a string.',
            'company_id.max' => 'The company ID may not be greater than 255 characters.',

            'job_category_id.required' => 'The job category ID field is required.',
            'job_category_id.string' => 'The job category ID must be a string.',
            'job_category_id.max' => 'The job category ID may not be greater than 255 characters.',
        ];
    }
}
