<?php

namespace App\Http\Requests;

use App\Support\ToolPages;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactMessageRequest extends FormRequest
{
    /** @var list<string> */
    public const TOPICS = ['support', 'privacy', 'copyright', 'business', 'other'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'topic' => ['required', Rule::in(self::TOPICS)],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /**
     * One translated message per field, whatever rule failed, in the page's language.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $messages = [];
        foreach ($this->rules() as $field => $rules) {
            foreach (['required', 'string', 'email', 'max', 'min', 'in'] as $rule) {
                $messages["$field.$rule"] = __("form_e_$field");
            }
        }

        return $messages;
    }

    protected function getRedirectUrl(): string
    {
        return ToolPages::url('contact', app()->getLocale()).'#contact-form';
    }
}
