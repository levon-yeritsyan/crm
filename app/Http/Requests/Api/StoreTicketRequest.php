<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest для создания новой заявки через публичный API.
 * Валидирует все поля, включая формат телефона E.164.
 */
class StoreTicketRequest extends FormRequest
{
    /**
     * Разрешает запрос для всех пользователей (публичный endpoint).
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации входящих данных.
     *
     * - name    : обязательное строковое поле, максимум 255 символов
     * - phone   : обязательный телефон в формате E.164 (^\+[1-9]\d{6,14}$)
     * - email   : обязательный корректный email
     * - subject : обязательная тема заявки, максимум 255 символов
     * - text    : обязательный текст сообщения, максимум 5000 символов
     * - files   : необязательный массив файлов, до 5 штук
     * - files.* : каждый файл до 10 МБ, допустимые расширения: jpg, png, pdf, doc, txt, zip
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['required', 'string', 'regex:/^\+[1-9]\d{6,14}$/'],
            'email'   => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'text'    => ['required', 'string', 'max:5000'],
            'files'   => ['nullable', 'array', 'max:5'],
            'files.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt,zip'],
        ];
    }

    /**
     * Кастомные сообщения об ошибках валидации.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone number must be in E.164 format (e.g. +79001234567).',
        ];
    }
}
