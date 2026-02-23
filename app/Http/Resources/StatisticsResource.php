<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource для преобразования статистики заявок в JSON-ответ.
 * Принимает ассоциативный массив с ключами daily, weekly, monthly.
 */
class StatisticsResource extends JsonResource
{
    /**
     * Преобразует статистику в массив для JSON-ответа.
     *
     * Ожидает, что $this->resource является массивом вида:
     * ['daily' => int, 'weekly' => int, 'monthly' => int].
     *
     * @param  Request $request
     * @return array{daily: int, weekly: int, monthly: int}
     */
    public function toArray(Request $request): array
    {
        return [
            'daily'   => $this->resource['daily'],
            'weekly'  => $this->resource['weekly'],
            'monthly' => $this->resource['monthly'],
        ];
    }
}
