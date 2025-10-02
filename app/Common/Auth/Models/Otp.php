<?php 

namespace App\Common\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Common\Auth\Models\OtpPurpose;

class Otp extends Model {

    protected $table = 'otp';

    protected $fillable = [
        'otp_purpose_id',
        'address',
        'type',
        'code',
        'used_at',
        'expired_at',
        'attemps_count',
        'max_attemps',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function purpose() : BelongsTo {
        return $this->belongsTo(OtpPurpose::class, 'otp_purpose_id');
    }
}