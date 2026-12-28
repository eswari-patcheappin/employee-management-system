<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class)
            ->withPivot(['can_read', 'can_edit', 'can_delete']);
    }

    public function hasPermission(string $moduleKey, string $action = 'read'): bool
    {
        if ($moduleKey === 'dashboard') {
            return true;
        }

        if ($this->role === 'admin') {
            return true;
        }

        $pivotColumn = match ($action) {
            'read' => 'can_read',
            'edit' => 'can_edit',
            'delete' => 'can_delete',
            default => null,
        };

        if ($pivotColumn === null) {
            return false;
        }

        if ($this->relationLoaded('permissions')) {
            $permission = $this->permissions->firstWhere('key', $moduleKey);

            return $permission !== null && (bool) $permission->pivot->{$pivotColumn};
        }

        return $this->permissions()
            ->where('key', $moduleKey)
            ->wherePivot($pivotColumn, true)
            ->exists();
    }
}
