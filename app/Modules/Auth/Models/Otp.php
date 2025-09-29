<?php 

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Otp extends Model {

    protected $table = 'otp';

    protected $fillable = [
        'otp_purpose_id',
        'address',
        'type',
        'code',
        'expired_at',
        'attempts_count',
        'max_attemps',
        
    ];

    public function user() : BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function role() : BelongsTo {
        return $this->belongsTo(Role::class)
    }
}