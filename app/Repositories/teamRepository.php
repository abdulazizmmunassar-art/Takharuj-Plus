<?php

namespace App\Repositories;

use App\Models\team;
use App\Repositories\BaseRepository;

class teamRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'team_leader_id',
        'students_id'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return team::class;
    }
}
