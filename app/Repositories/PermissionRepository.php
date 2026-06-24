<?php

namespace App\Repositories;

// use App\Models\Permission;
// use App\Models\Role;
 use App\Models\Page;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
//use Prettus\Repository\Eloquent\BaseRepository;
use App\Repositories\BaseRepository;
/**
 * Class PermissionRepository
 * @package App\Repositories
 * @version December 6, 2020, 6:20 pm UTC
*/

class PermissionRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'page_id',
        'permission_name',
        'title_ar',
        'title_en',
        'description',
        'guard_name'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Permission::class;
    }

     public function givePermissionToRole(array $input){
        $role = Role::findOrfail($input['roleId']);
        $role->givePermissionTo($input['permission']);
    }

    public function revokePermissionToRole(array $input){
        $role = Role::findOrfail($input['roleId']);
        $role->revokePermissionTo($input['permission']);
    }

    public function roleHasPermission(array $input){
        $role = Role::findOrfail($input['roleId']);
        if($role->hasPermissionTo($input['permission'])){
            return ['result'=>1];
        }
        return ['result'=>0];
    }
}
