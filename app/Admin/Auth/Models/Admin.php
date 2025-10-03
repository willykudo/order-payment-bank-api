<?php 

namespace App\Admin\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Common\Auth\Models\User;
use App\Common\Auth\Models\Role;

class Admin extends Model {

    protected $fillable = [
        'user_id',
        'name',
        'photo',
        'address',
    ];

    public function user() : BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function role() : BelongsTo {
        return $this->belongsTo(Role::class);
    }
}