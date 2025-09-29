<?php 

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasswordReset extends Model {

    protected $table = 'password_resets';

    protected $fillable = [
        'user_id',
        'token',
        'expired_at',
        'used_at',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'used_at' => 'datetime'
    ];

    public function user() : BelongsTo {
        return $this->belongsTo(User::class);
    }
}