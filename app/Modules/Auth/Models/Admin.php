<?php 

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read User $user
 * @property-read Role $role
 */
class Admin extends Model {

    protected $fillable = [
        'user_id',
        'name',
        'photo',
        'address',
    ];

    /**
     * @return BelongsTo<User,Admin>
     */
    public function user() : BelongsTo {
        /** @var BelongsTo<User,Admin> $relation */
        $relation = $this->belongsTo(User::class);
        return $relation;
    }

    /**
     * @return BelongsTo<Role,Admin>
     */
    public function role() : BelongsTo {
        /** @var BelongsTo<Role,Admin> $relation */
        $relation = $this->belongsTo(Role::class);
        return $relation;
    }
}