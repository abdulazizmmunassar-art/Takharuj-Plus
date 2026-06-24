<?php

namespace App\Repositories;

use App\Models\application_join;
use App\Repositories\BaseRepository;

class application_joinRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'team_leader_id',
        'team_leader_details',
        'students_id',
        'students_details',
        'status'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return application_join::class;
    }
}
