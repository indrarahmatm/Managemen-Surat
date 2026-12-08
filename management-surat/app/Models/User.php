<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'permissions', 'api_token'])]
#[Hidden(['password', 'remember_token', 'api_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'admin' => 'Administrator',
        'operator' => 'Operator',
        'viewer' => 'Pimpinan',
    ];

    public const PERMISSIONS = [
        'letters.view' => 'Lihat surat',
        'letters.create' => 'Tambah surat',
        'letters.update' => 'Ubah surat',
        'letters.delete' => 'Hapus surat',
        'letters.import' => 'Impor CSV',
        'letters.export' => 'Ekspor Excel/PDF',
        'attachments.manage' => 'Kelola lampiran',
        'dispositions.manage' => 'Kelola disposisi surat',
        'users.manage' => 'Kelola pengguna',
        'backup.manage' => 'Backup & restore',
        'api.token' => 'Token API',
        'activity.view' => 'Lihat log aktivitas',
    ];

    public const DEFAULT_PERMISSIONS = [
        'admin' => [
            'letters.view', 'letters.create', 'letters.update', 'letters.delete',
            'letters.import', 'letters.export', 'attachments.manage', 'dispositions.manage',
            'users.manage', 'backup.manage', 'api.token', 'activity.view',
        ],
        'operator' => [
            'letters.view', 'letters.create', 'letters.update', 'letters.import',
            'letters.export', 'attachments.manage', 'dispositions.manage', 'api.token',
        ],
        'viewer' => [
            'letters.view', 'letters.export', 'activity.view',
        ],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'permissions' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function effectivePermissions(): array
    {
        if (is_array($this->permissions)) {
            return $this->permissions;
        }

        return self::DEFAULT_PERMISSIONS[$this->role] ?? [];
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->effectivePermissions(), true);
    }

    public function canViewLetters(): bool
    {
        return $this->hasPermission('letters.view');
    }

    public function canCreateLetters(): bool
    {
        return $this->hasPermission('letters.create');
    }

    public function canUpdateLetters(): bool
    {
        return $this->hasPermission('letters.update');
    }

    public function canDeleteLetters(): bool
    {
        return $this->hasPermission('letters.delete');
    }

    public function canImportLetters(): bool
    {
        return $this->hasPermission('letters.import');
    }

    public function canManageAttachments(): bool
    {
        return $this->hasPermission('attachments.manage');
    }

    public function canManageDispositions(): bool
    {
        return $this->hasPermission('dispositions.manage');
    }

    public function canManageUsers(): bool
    {
        return $this->hasPermission('users.manage');
    }

    public function canBackup(): bool
    {
        return $this->hasPermission('backup.manage');
    }

    public function canExport(): bool
    {
        return $this->hasPermission('letters.export');
    }

    public function canManageApiToken(): bool
    {
        return $this->hasPermission('api.token');
    }

    public function canViewActivity(): bool
    {
        return $this->hasPermission('activity.view');
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }

    public function roleClasses(): string
    {
        return match ($this->role) {
            'admin' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'operator' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            default => 'bg-slate-100 text-slate-600 ring-slate-200',
        };
    }

    public function generateApiToken(): string
    {
        $plain = bin2hex(random_bytes(32));
        $this->forceFill(['api_token' => hash('sha256', $plain)])->save();

        return $plain;
    }

    public function revokeApiToken(): void
    {
        $this->forceFill(['api_token' => null])->save();
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }
}
