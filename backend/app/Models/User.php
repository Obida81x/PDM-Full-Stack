<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * A dashboard account. Logs in with username + password; `role` decides what the account may do.
 */
class User extends Authenticatable
{
    // ───────── Roles ─────────
    public const OWNER = 'owner';   // everything, including accounts
    public const EDITOR = 'editor'; // edits content, reads everything else
    public const VIEWER = 'viewer'; // read only
    public const ROLES = [self::OWNER, self::EDITOR, self::VIEWER];
    // ───────── End of Roles ─────────

    /** Only these attributes can be mass assigned (the role / active flag are set explicitly by the controllers). */
    protected $fillable = ['name', 'username', 'email', 'password', 'role', 'active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',      // hashed automatically when assigned
            'active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /** Shape the dashboard expects (never includes the password). */
    public function toPanel(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'active' => $this->active,
            'createdAt' => $this->created_at?->toIso8601String(),
            'lastLogin' => $this->last_login_at?->toIso8601String(),
        ];
    }
}
