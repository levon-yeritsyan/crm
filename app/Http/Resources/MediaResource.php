<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource для преобразования модели Media (spatie/laravel-medialibrary) в JSON-ответ.
 * Включает метаданные файла и полный URL для скачивания.
 */
class MediaResource extends JsonResource
{
    /**
     * Преобразует медиафайл в массив для JSON-ответа.
     *
     * Поле download_url формируется через getFullUrl() и содержит
     * абсолютный путь к файлу на диске storage.
     *
     * @param  Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'file_name'    => $this->file_name,
            'mime_type'    => $this->mime_type,
            'size'         => $this->size,
            'download_url' => $this->getFullUrl(),
        ];
    }
}
