<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterDisposition extends Model
{
    public const STATUSES = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'letter_id',
        'kepada',
        'instruksi',
        'batas_waktu',
        'status',
        'catatan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'batas_waktu' => 'date',
        ];
    }

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            'diproses' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            default => 'bg-amber-50 text-amber-700 ring-amber-200',
        };
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'selesai'
            && $this->batas_waktu !== null
            && $this->batas_waktu->isBefore(today());
    }
}
