<?php 

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Models\User;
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

    /**
     * @return BelongsTo<PasswordReset,User>
     */
    public function user() : BelongsTo {
        /** @var BelongsTo<PasswordReset,User> $relation */
        $relation = $this->belongsTo(User::class);
        return $relation;
    }
}