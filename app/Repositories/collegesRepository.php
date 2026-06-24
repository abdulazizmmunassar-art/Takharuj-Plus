<?php

namespace App\Repositories;

use App\Models\colleges;
use App\Repositories\BaseRepository;

class collegesRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'name',
        'status'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return colleges::class;
    }
}
