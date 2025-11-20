<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;

class PageRequest extends FormRequest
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
        $pageId = $this->route('page') ? $this->route('page')->id : null;

        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'sometimes|string|max:255|unique:pages,slug,' . $pageId,
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // Only add new rules if columns exist
        if (Schema::hasColumn('pages', 'published')) {
            $rules['published'] = 'sometimes|boolean';
        }

        if (Schema::hasColumn('pages', 'show_in_menu')) {
            $rules['show_in_menu'] = 'sometimes|boolean';
        }

        if (Schema::hasColumn('pages', 'menu_order')) {
            $rules['menu_order'] = 'sometimes|integer|min:0';
        }

        if (Schema::hasColumn('pages', 'meta_title')) {
            $rules['meta_title'] = 'nullable|string|max:255';
        }

        if (Schema::hasColumn('pages', 'meta_description')) {
            $rules['meta_description'] = 'nullable|string|max:500';
        }

        if (Schema::hasColumn('pages', 'meta_keywords')) {
            $rules['meta_keywords'] = 'nullable|string|max:255';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The page title is required.',
            'slug.unique' => 'This slug is already taken. Please choose a different one.',
            'content.required' => 'The page content is required.',
            'featured_image.image' => 'The featured image must be a valid image file.',
            'featured_image.max' => 'The featured image size should not exceed 2MB.',
        ];
    }
}
