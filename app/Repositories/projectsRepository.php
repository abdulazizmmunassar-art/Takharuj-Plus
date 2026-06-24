<?php

namespace App\Repositories;

use App\Models\projects;
use App\Repositories\BaseRepository;

class projectsRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'team_leader_id',
        'title',
        'details',
        'file',
        'supervisor_id',
        'supervisor_details',
        'status'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return projects::class;
    }
}
