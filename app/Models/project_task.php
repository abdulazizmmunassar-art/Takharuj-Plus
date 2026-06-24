<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class project_task extends Model
{
    protected $table = 'project_tasks';

    protected $fillable = [
        'project_id',
        'created_by',
        'title',
        'details',
        'due_date',
        'due_time',
        'status',
    ];

    protected $casts = [
        'details' => 'string',
        'due_date' => 'date',
        'status' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(\App\Models\projects::class, 'project_id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}