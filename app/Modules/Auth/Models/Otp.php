<?php 

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Models\OtpPurpose;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $code
 * @property \Illuminate\Support\Carbon $expired_at
 * @property-read OtpPurpose $purpose
 */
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

    /**
     * @return BelongsTo<Otp,OtpPurpose>
     */
    public function purpose() : BelongsTo {
        /** @var BelongsTo<Otp,OtpPurpose> $relation*/
        $relation = $this->belongsTo(OtpPurpose::class, 'otp_purpose_id');
        return $relation;
    }
}