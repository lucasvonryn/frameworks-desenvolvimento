<?php

namespace App\Models;

use App\Models\Claim;
use App\Models\Comment;
use App\Models\ItemStatusLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    public const CATEGORIES = [
        'Eletrônicos',
        'Documentos',
        'Vestuário',
        'Outros',
    ];

    public const STATUS_LABELS = [
        'perdido' => 'Perdido',
        'encontrado' => 'Encontrado',
        'em_verificacao' => 'Em verificação',
        'devolvido' => 'Devolvido',
    ];

    public const TYPE_LABELS = [
        'found' => 'Encontrado',
        'lost' => 'Perdido',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'description',
        'category',
        'location_text',
        'latitude',
        'longitude',
        'photo_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(ItemStatusLog::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }
}
