<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourierCredential extends Model
{
    use HasFactory;

    protected $fillable = [
        'courier_name',
        'api_url',
        'api_key',
        'api_secret',
        'username',
        'password',
        'clientId',
        'bearer_token',
        'token_expiry',
        'status',
    ];

    protected $casts = [
        'token_expiry' => 'datetime',
        'status' => 'boolean',
    ];

    /**
     * Check if the token is expired
     * 
     * @return bool
     */
    public function isTokenExpired(): bool
    {
        if (empty($this->bearer_token)) {
            return true;
        }

        if (empty($this->token_expiry)) {
            return true;
        }

        return $this->token_expiry->isPast();
    }

    /**
     * Check if token is valid (exists and not expired)
     * 
     * @return bool
     */
    public function hasValidToken(): bool
    {
        return !empty($this->bearer_token) && !$this->isTokenExpired();
    }

    /**
     * Update the bearer token and expiry in database
     * 
     * @param string $token
     * @param int $expiresInMinutes - Token validity in minutes
     * @return bool
     */
    public function updateToken(string $token, int $expiresInMinutes = 60): bool
    {
        return $this->update([
            'bearer_token' => $token,
            'token_expiry' => now()->addMinutes($expiresInMinutes),
        ]);
    }

    /**
     * Clear the bearer token
     * 
     * @return bool
     */
    public function clearToken(): bool
    {
        return $this->update([
            'bearer_token' => null,
            'token_expiry' => null,
        ]);
    }

    /**
     * Get credential by courier name
     * 
     * @param string $courierName
     * @return self|null
     */
    public static function getByCourierName(string $courierName): ?self
    {
        return self::where('courier_name', $courierName)
            ->where('status', true)
            ->first();
    }
}

