<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JwtRefreshToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'token_id',
        'token_hash',
        'user_agent',
        'ip',
        'expires_at',
        'revoked_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return now()->greaterThan($this->expires_at);
    }

    public function isRevoked(): bool
    {
        return !is_null($this->revoked_at);
    }
}
