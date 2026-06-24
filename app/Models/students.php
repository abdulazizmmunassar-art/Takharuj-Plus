<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class students extends Model
{
    public $table = 'students';

    public $fillable = [
        'users_id',
        'name',
        'academic_number',
        'colleges_id',
        'department_management_id',
        'team_leader',
        'details'
    ];

    protected $casts = [
        'name' => 'string',
        'details' => 'string'
    ];

    public static array $rules = [
        'name' => 'required|string|max:255',
        'details' => 'nullable|string|max:65535',
        'academic_number' => 'required',
        'colleges_id' => 'required',
        'department_management_id' => 'required',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    public function User(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'users_id');
    }
    

        public function department()
    {
        return $this->belongsTo(\App\Models\department_management::class, 'department_management_id');
    }
    public function colleges()
    {
        return $this->belongsTo(\App\Models\colleges::class, 'colleges_id');
    }
        public function teamMembers()
    {
        return $this->hasMany(\App\Models\team::class, 'team_leader_id');
    }
}