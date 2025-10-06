<?php

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Models\Admin;
use App\Modules\Auth\Models\Customer;
use App\Modules\Auth\Models\PasswordReset;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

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

    /**
     * @return HasOne<User,Customer>
     */
    public function customer(): HasOne {
        /** @var HasOne<User,Customer> $relation */
        $relation = $this->hasOne(Customer::class);
        return $relation;
    }

    /**
     * @return HasOne<User,Admin>
     */
    public function admin(): HasOne {
        /** @var HasOne<User,Admin> $relation */
        $relation = $this->hasOne(Admin::class);
        return $relation;
    }

    /**
     * @return HasMany<User,PasswordReset>
     */
    public function passwordResets(): HasMany {
        /** @var HasMany<User,PasswordReset> $relation */
        $relation = $this->hasMany(PasswordReset::class);
        return $relation;
    }
}