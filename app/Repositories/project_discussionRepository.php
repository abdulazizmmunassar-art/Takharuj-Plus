<?php

namespace App\Repositories;

use App\Models\project_discussion;
use App\Repositories\BaseRepository;

class project_discussionRepository extends BaseRepository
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
        return project_discussion::class;
    }
}
