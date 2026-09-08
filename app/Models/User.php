<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasPermissions;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, SoftDeletes;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasRoles;
    use HasPermissions;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'mobile_no',
        'cod_amount',
        'mobile_no',
        'type',
        'gender',
        'address',
        'zip_code',
        'city',
        'state',
        'country',
        'company',
        'role_id',
        'status',
        'is_verify',
        'client_code',
        'wallet_balance',
        'terms_condition',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    public function getAuthIdentifier()
    {
        return $this->id;
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    public function isAdmin()
    {
        return $this->type == 0;
    }

    public function isVendor()
    {
        return $this->type == 1;
    }

    public function isStaff()
    {
        return $this->type == 2;
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function hasPermission($module, $action)
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (!$this->role_id || !$this->role) {
            return false;
        }

        $permissions = $this->role->permissions[$module] ?? [];
        return isset($permissions['all']) && $permissions['all'] || isset($permissions[$action]) && $permissions[$action];
    }

    public function vendorDetails()
    {
        return $this->hasOne(VendorDetail::class);
    }
}
