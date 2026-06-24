<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class projects extends Model
{
    public $table = 'projects';

    public $fillable = [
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
        'status' => 'boolean'
    ];

    public static array $rules = [

        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

        public function tasks()
    {
        return $this->hasMany(\App\Models\project_task::class, 'project_id')
            ->orderByDesc('created_at');
    }
        public function messages()
    {
        return $this->hasMany(\App\Models\project_message::class, 'project_id')
            ->orderBy('created_at', 'asc');
    }
        public function team_leader(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\students::class, 'team_leader_id');
    }  
    
    public function discussions()
    {
        return $this->hasMany(\App\Models\project_discussion::class, 'project_id')
            ->orderByDesc('created_at');
    }
        public function supervisor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\supervisor::class, 'supervisor_id');
    }  
    
}
