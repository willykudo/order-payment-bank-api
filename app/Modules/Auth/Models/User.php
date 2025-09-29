<?php

namespace App\Modules\Auth\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable {

    protected $fillable = [
        'email',
        'phone',
        'password',
        'is_active'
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