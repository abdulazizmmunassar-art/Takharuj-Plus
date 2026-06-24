<?php

namespace App\Repositories;

use App\Models\graduation_projects;
use App\Repositories\BaseRepository;

class graduation_projectsRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'name',
        'details',
        'file'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return graduation_projects::class;
    }
}
