<?php

namespace App\Repositories;

use App\Models\project_proposal;
use App\Repositories\BaseRepository;

class project_proposalRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'title',
        'details',
        'file',
        'user_id',
        'user_details',
        'status'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return project_proposal::class;
    }
}
