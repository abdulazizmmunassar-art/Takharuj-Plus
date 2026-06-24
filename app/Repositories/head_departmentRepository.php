<?php

namespace App\Repositories;

use App\Models\head_department;
use App\Repositories\BaseRepository;

class head_departmentRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'name',
        'details',
        'users_id',
        'colleges_id',
        'department_management_id',
        'job_number'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return head_department::class;
    }
}