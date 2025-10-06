<?php 

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Models\Otp;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OtpPurpose extends Model {

    protected $table = 'otp_purpose';

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * @return HasMany<OtpPurpose,Otp>
     */
    public function otps() : HasMany {
        /** @var HasMany<OtpPurpose,Otp> $relation */
        $relation = $this->hasMany(Otp::class);
        return $relation;
    }
}