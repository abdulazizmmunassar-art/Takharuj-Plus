<?php

namespace App\Repositories;

use App\Models\advertisements;
use App\Repositories\BaseRepository;

class advertisementsRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'title',
        'details',
        'image',
        'status',
        'sort_id'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return advertisements::class;
    }
}
