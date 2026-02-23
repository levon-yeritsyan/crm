<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest для обновления статуса заявки через административную панель.
 * Доступен только авторизованным пользователям с ролью manager или admin.
 */
class UpdateTicketStatusRequest extends FormRequest
{
    /**
     * Авторизация выполняется на уровне middleware (роль manager|admin).
     * Поэтому здесь всегда возвращаем true.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации.
     *
     * - status : обязательное поле, допустимые значения: new, in_progress, processed
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'in:new,in_progress,processed'],
        ];
    }
}
