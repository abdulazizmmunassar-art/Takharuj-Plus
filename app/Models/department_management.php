<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class department_management extends Model
{
    public $table = 'department_management';

       public $fillable = [
    'colleges_id',
    'name',
    'team_minimum',
    'team_maximum',
    'supervisor_id',
    'head_department_id',
    'status'
];

    protected $casts = [
        'name' => 'string',
        'status' => 'boolean'
    ];

    public static array $rules = [
        'colleges_id' => 'required',
        'name' => 'required|string|max:255',
        'status' => 'required|boolean',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

        public function college()
    {
        return $this->belongsTo(\App\Models\colleges::class, 'colleges_id');
    }

            public function headDepartment()
    {
        return $this->belongsTo(\App\Models\head_department::class, 'head_department_id');
    }

}
