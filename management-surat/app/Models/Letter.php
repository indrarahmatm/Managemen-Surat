<?php

namespace App\Models;

use Database\Factories\LetterFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Letter extends Model
{
    /** @use HasFactory<LetterFactory> */
    use HasFactory, SoftDeletes;

    public const TYPES = [
        'keluar' => 'Surat Keluar',
        'masuk' => 'Surat Masuk',
    ];

    public const STATUSES = [
        'draft' => 'Draft',
        'terkirim' => 'Terkirim',
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
    ];

    public const STATUSES_BY_TYPE = [
        'keluar' => ['draft', 'terkirim', 'selesai'],
        'masuk' => ['baru', 'diproses', 'selesai'],
    ];

    protected $fillable = [
        'type',
        'nomor_surat',
        'tanggal',
        'perihal',
        'tujuan',
        'pengirim',
        'alamat',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeOfType(Builder $query, string $type): void
    {
        $query->where('type', $type);
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            $query->where('nomor_surat', 'like', "%{$term}%")
                ->orWhere('perihal', 'like', "%{$term}%")
                ->orWhere('tujuan', 'like', "%{$term}%")
                ->orWhere('pengirim', 'like', "%{$term}%")
                ->orWhere('alamat', 'like', "%{$term}%")
                ->orWhere('keterangan', 'like', "%{$term}%")
                ->orWhereHas('attachments', function (Builder $query) use ($term): void {
                    $query->where('nama', 'like', "%{$term}%");
                });
        });
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            'draft' => 'bg-slate-100 text-slate-600 ring-slate-200',
            'terkirim' => 'bg-blue-50 text-blue-700 ring-blue-200',
            'baru' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'diproses' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            default => 'bg-slate-100 text-slate-600 ring-slate-200',
        };
    }

    /**
     * The counterpart the letter is addressed to or received from.
     */
    public function party(): string
    {
        return $this->type === 'masuk'
            ? ($this->pengirim ?: '—')
            : ($this->tujuan ?: '—');
    }

    public function partyLabel(): string
    {
        return $this->type === 'masuk' ? 'Pengirim' : 'Tujuan';
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(LetterAttachment::class);
    }

    public function dispositions(): HasMany
    {
        return $this->hasMany(LetterDisposition::class);
    }

    public static function statusesFor(string $type): array
    {
        return self::STATUSES_BY_TYPE[$type] ?? array_keys(self::STATUSES);
    }
}
