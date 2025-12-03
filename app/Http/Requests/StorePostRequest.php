<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
            'title' => 'required|string|min:2',
            'body' => ['required', 'string', 'min:2'],
            'tags' => 'array',
            'tags.*' => 'string|min:2',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Title chahinxa hai',
            'title.min' => "Kam se kam :min characters ko title halnu parxa",
            'title.string' => 'Title string type ko hunu parxa',
            'body.required' => 'Body chahinxa hai',
            'body.min' => "Kam se kam :min characters ko body halnu parxa",
            'body.string' => 'Body string type ko hunu parxa',
        ];
    }

}
