<?php

namespace App\Repositories;

use App\Models\supervisor;
use App\Repositories\BaseRepository;

class supervisorRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'users_id',
        'name',
        'details'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return supervisor::class;
    }
}
