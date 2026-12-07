<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LetterAttachment extends Model
{
    protected $fillable = [
        'letter_id',
        'path',
        'nama',
        'ukuran',
    ];

    protected function casts(): array
    {
        return [
            'ukuran' => 'integer',
        ];
    }

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    public function url(): string
    {
        return '/storage/'.$this->path;
    }

    public function isImage(): bool
    {
        return (bool) preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $this->nama);
    }

    public function sizeLabel(): string
    {
        if ($this->ukuran >= 1024 * 1024) {
            return number_format($this->ukuran / (1024 * 1024), 1, ',', '.').' MB';
        }

        if ($this->ukuran >= 1024) {
            return number_format($this->ukuran / 1024, 0, ',', '.').' KB';
        }

        return $this->ukuran.' B';
    }

    public function deleteFile(): void
    {
        Storage::disk('public')->delete($this->path);
    }
}
