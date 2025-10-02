<?php 

namespace App\Customer\Register\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Common\Auth\Models\User;

class Customer extends Model {

    protected $fillable = [
        'user_id',
        'name',
        'photo',
        'address',
    ];

    public function user() : BelongsTo {
        return $this->belongsTo(User::class);
    }
}