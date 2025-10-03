<?php

namespace App\Common\Auth\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Customer\Auth\Models\Customer;
use App\Admin\Auth\Models\Admin;
use App\Common\Auth\Models\PasswordReset;

class User extends Authenticatable {

    use HasApiTokens, Notifiable;

    protected $fillable = [
        'email',
        'phone',
        'password',
        'is_active'
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    protected $hidden = [
        'password', 
    ];

    public function customer(): HasOne {
        return $this->hasOne(Customer::class);
    }

    public function admin(): HasOne {
        return $this->hasOne(Admin::class);
    }

    public function passwordResets(): HasMany {
        return $this->hasMany(PasswordReset::class);
    }
}