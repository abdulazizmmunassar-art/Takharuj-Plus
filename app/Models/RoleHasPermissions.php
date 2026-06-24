<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class RoleHasPermissions extends Model
{

    public $table = 'role_has_permissions';
    protected $fillable = [
        'permission_id', 'role_id'
    ];

        /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     **/
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id','id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     **/
    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_id','id');
    }



}
