<?php

namespace App\Http\Requests\Recipe;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRecipeRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'], // check if category exists in categories table
            'description' => ['required', 'string', 'max:255'],
            'ingredients' => ['required', 'string'],
            'instructions' => ['required', 'string'],
            'minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'image_path' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,webp'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required',
            'title.max' => 'Title cannot exceed 255 characters',
            'category_id.required' => 'Category is required',
            'category_id.exists' => 'Invalid category',
            'description.required' => 'Description is required',
            'description.max' => 'Description cannot exceed 255 characters',
            'ingredients.required' => 'Ingredients are required',
            'instructions.required' => 'Instructions are required',
            'minutes.required' => 'Minutes are required',
            'minutes.integer' => 'Minutes must be an integer',
            'minutes.min' => 'Minutes must be at least 1',
            'minutes.max' => 'Minutes cannot exceed 1440',
            'servings.required' => 'Servings are required',
            'servings.integer' => 'Servings must be an integer',
            'servings.min' => 'Servings must be at least 1',
            'servings.max' => 'Servings cannot exceed 50',
        ];
    }

    /*
     * change attribute name to be more user friendly
     *
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'category',
            'instructions' => 'method',
        ];
    }
}
