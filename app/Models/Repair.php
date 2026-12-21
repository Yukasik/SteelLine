<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['workshop', 'equipment', 'inventory', 'priority', 'date', 'description', 'status_id', 'comment'])]
class Repair extends Model
{
    public const WORKSHOPS = ['Доменный цех', 'Сталеплавильный цех', 'Прокатный цех', 'Литейный цех'];

    public const EQUIPMENT = ['Доменная печь', 'Конвертер', 'Прокатный стан', 'Мостовой кран', 'Ленточный конвейер'];

    public const PRIORITIES = ['плановый', 'срочный', 'аварийный'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(RepairHistory::class)->latest();
    }
}
