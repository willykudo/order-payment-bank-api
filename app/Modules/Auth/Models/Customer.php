<?php 

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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