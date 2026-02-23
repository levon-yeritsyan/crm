<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource для преобразования модели Ticket в JSON-ответ.
 * Включает связанного клиента и вложенные медиафайлы (если загружены).
 */
class TicketResource extends JsonResource
{
    /**
     * Преобразует заявку в массив для JSON-ответа.
     *
     * Поля customer и files включаются только если соответствующие
     * отношения были загружены через with() (lazy loading не используется).
     *
     * @param  Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'subject'     => $this->subject,
            'text'        => $this->text,
            'status'      => $this->status,
            'answered_at' => $this->answered_at?->toIso8601String(),
            'created_at'  => $this->created_at->toIso8601String(),
            'updated_at'  => $this->updated_at->toIso8601String(),
            'customer'    => new CustomerResource($this->whenLoaded('customer')),
            'files'       => MediaResource::collection($this->whenLoaded('media')),
        ];
    }
}
