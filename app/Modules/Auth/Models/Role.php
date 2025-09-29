<?php 

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model {

    protected $fillable = [
        'slug',
        'name',
    ];

    public function admins() : HasMany {
        return $this->HasMany(Admin::class);
    }
}