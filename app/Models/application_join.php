<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class application_join extends Model
{
    public $table = 'application_join';

    public $fillable = [
        'team_leader_id',
        'team_leader_details',
        'students_id',
        'students_details',
        'status'
    ];

    protected $casts = [
        'team_leader_details' => 'string',
        'students_details' => 'string',
    ];

    public static array $rules = [

        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

   public function team_leader(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\students::class, 'team_leader_id');
    }  

       public function students(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\students::class, 'students_id');
    }  
    
}
