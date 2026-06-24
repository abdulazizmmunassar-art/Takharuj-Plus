<?php

namespace App\Repositories;

use App\Models\department_management;
use App\Repositories\BaseRepository;

class department_managementRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'colleges_id',
        'name',
        'status'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return department_management::class;
    }
}
