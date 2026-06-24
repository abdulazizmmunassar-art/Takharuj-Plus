<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class project_discussion extends Model
{
    public $table = 'project_discussion';

    public $fillable = [
        'project_id', // 👈 جديد
        'team_leader_id',
        'title',
        'details',
        'file',
        'supervisor_id',
        'supervisor_details',
        'status'
    ];

    protected $casts = [
        'title' => 'string',
        'details' => 'string',
        'file' => 'string',
        'supervisor_details' => 'string',
        'status' => 'int'
    ];

    public static array $rules = [
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

          public function team_leader(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\students::class, 'team_leader_id');
    }  
        public function project(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\projects::class, 'project_id');
    }

    public function supervisor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\supervisor::class, 'supervisor_id');
    }   
}
