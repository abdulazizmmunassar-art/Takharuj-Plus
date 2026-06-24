<?php

namespace App\Repositories;

use App\Models\dean;
use App\Repositories\BaseRepository;

class deanRepository extends BaseRepository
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
        return dean::class;
    }
}
