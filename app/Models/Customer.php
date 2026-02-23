<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель клиента, отправившего заявку.
 *
 * @property int    $id
 * @property string $name   Полное имя клиента
 * @property string $phone  Номер телефона в формате E.164 (например +79001234567)
 * @property string $email  Электронная почта клиента
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
    ];

    /**
     * Возвращает все заявки, принадлежащие данному клиенту.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Ticket>
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
