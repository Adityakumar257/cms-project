<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // allow all authenticated users
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        return [
            'title'           => 'required|string|max:255',
            'content'         => 'required|string',
            'featured_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published'       => 'boolean',
        ];
    }

    /**
     * Run after validation — auto-generate slug.
     */
    protected function passedValidation(): void
    {
        if ($this->has('title')) {
            $this->merge([
                'slug' => Str::slug($this->input('title'))
            ]);
        }
    }
}
