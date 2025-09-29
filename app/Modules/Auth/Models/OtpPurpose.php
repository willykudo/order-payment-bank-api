<?php 

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OtpPurpose extends Model {

    protected $table = 'otp_purpose';

    protected $fillable = [
        'name',
        'description',
    ];

    public function otps() : HasMany {
        return $this->hasMany(Otp::class);
    }
}