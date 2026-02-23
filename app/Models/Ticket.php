<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Модель заявки (тикета) от клиента.
 *
 * @property int         $id
 * @property int         $customer_id  Идентификатор клиента
 * @property string      $subject      Тема заявки
 * @property string      $text         Текст сообщения
 * @property string      $status       Статус: new | in_progress | processed
 * @property Carbon|null $answered_at  Дата ответа менеджера (устанавливается при статусе processed)
 * @property Carbon      $created_at
 * @property Carbon      $updated_at
 */
class Ticket extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'customer_id',
        'subject',
        'text',
        'status',
        'answered_at',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
    ];

    /**
     * Возвращает клиента, которому принадлежит заявка.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Customer, Ticket>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Scope: заявки, созданные сегодня.
     *
     * @param  Builder<Ticket> $query
     * @return Builder<Ticket>
     */
    public function scopeDaily(Builder $query): Builder
    {
        return $query->whereDate('created_at', Carbon::today());
    }

    /**
     * Scope: заявки, созданные на текущей неделе (пн–вс).
     *
     * @param  Builder<Ticket> $query
     * @return Builder<Ticket>
     */
    public function scopeWeekly(Builder $query): Builder
    {
        return $query->whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ]);
    }

    /**
     * Scope: заявки, созданные в текущем месяце.
     *
     * @param  Builder<Ticket> $query
     * @return Builder<Ticket>
     */
    public function scopeMonthly(Builder $query): Builder
    {
        return $query->whereMonth('created_at', Carbon::now()->month)
                     ->whereYear('created_at', Carbon::now()->year);
    }

    /**
     * Scope: фильтрация заявок по статусу.
     * Если $status равен null — фильтр не применяется.
     *
     * @param  Builder<Ticket> $query
     * @param  string|null     $status  Допустимые значения: new, in_progress, processed
     * @return Builder<Ticket>
     */
    public function scopeFilterByStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    /**
     * Scope: фильтрация заявок по email клиента (частичное совпадение).
     * Если $email равен null — фильтр не применяется.
     *
     * @param  Builder<Ticket> $query
     * @param  string|null     $email
     * @return Builder<Ticket>
     */
    public function scopeFilterByEmail(Builder $query, ?string $email): Builder
    {
        return $email
            ? $query->whereHas('customer', fn (Builder $q) => $q->where('email', 'like', "%{$email}%"))
            : $query;
    }

    /**
     * Scope: фильтрация заявок по телефону клиента (частичное совпадение).
     * Если $phone равен null — фильтр не применяется.
     *
     * @param  Builder<Ticket> $query
     * @param  string|null     $phone
     * @return Builder<Ticket>
     */
    public function scopeFilterByPhone(Builder $query, ?string $phone): Builder
    {
        return $phone
            ? $query->whereHas('customer', fn (Builder $q) => $q->where('phone', 'like', "%{$phone}%"))
            : $query;
    }

    /**
     * Scope: фильтрация заявок по диапазону дат создания.
     * Любой из параметров может быть null — в этом случае граница не применяется.
     *
     * @param  Builder<Ticket> $query
     * @param  string|null     $from  Дата начала в формате Y-m-d
     * @param  string|null     $to    Дата окончания в формате Y-m-d
     * @return Builder<Ticket>
     */
    public function scopeFilterByDate(Builder $query, ?string $from, ?string $to): Builder
    {
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }
}
