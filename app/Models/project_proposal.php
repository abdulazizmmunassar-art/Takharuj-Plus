<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class project_proposal extends Model
{
    public $table = 'project_proposal';

    public $fillable = [
        'team_leader_id',
        'title',
        'details',
        'file',
        'user_id',
        'user_details',
        'status'
    ];

    protected $casts = [
    ];

    public static array $rules = [
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

        public function supervisor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\supervisor::class, 'user_id');
    }  


           public function team_leader(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\students::class, 'team_leader_id');
    }  
}
