<?php 

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Models\Admin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model {

    protected $fillable = [
        'slug',
        'name',
    ];

    /**
     * @return HasMany<Role,Admin>
     */
    public function admins() : HasMany {
        /** @var HasMany<Role,Admin> $relation */
        $relation = $this->HasMany(Admin::class);
        return $relation;
    }
}