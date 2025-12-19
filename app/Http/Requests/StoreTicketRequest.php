<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s\-\(\)]+$/'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажите ваше имя.',
            'email.required' => 'Укажите email.',
            'email.email' => 'Введите корректный email.',
            'phone.regex' => 'Введите корректный номер телефона.',
            'subject.required' => 'Укажите тему обращения.',
            'message.required' => 'Напишите сообщение.',
            'message.max' => 'Сообщение слишком длинное (макс. 5000 символов).',
            'attachments.max' => 'Можно прикрепить максимум 5 файлов.',
            'attachments.*.max' => 'Размер файла не должен превышать 10 МБ.',
        ];
    }
}
