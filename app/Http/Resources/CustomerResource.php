<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource для преобразования модели Customer в JSON-ответ.
 * Возвращает базовые поля клиента: id, name, phone, email.
 */
class CustomerResource extends JsonResource
{
    /**
     * Преобразует клиента в массив для JSON-ответа.
     *
     * @param  Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
        ];
    }
}
