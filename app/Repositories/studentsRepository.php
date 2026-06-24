<?php

namespace App\Repositories;

use App\Models\students;
use App\Repositories\BaseRepository;

class studentsRepository extends BaseRepository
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
        return students::class;
    }
}
