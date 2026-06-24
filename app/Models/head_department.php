<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class head_department extends Model
{
    public $table = 'head_department';

    public $fillable = [
        'users_id',
        'name',
        'colleges_id',
        'department_management_id',
        'job_number',
        'details'
    ];

    protected $casts = [
        'name' => 'string',
        'details' => 'string'
    ];

    public static array $rules = [
        'name' => 'required|string|max:255',
        'details' => 'nullable|string|max:65535',
        'colleges_id' => 'required',
        'department_management_id' => 'nullable',
        'job_number' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    public function User(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'users_id');
    }

    public function colleges(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\colleges::class, 'colleges_id');
    }

    public function managedDepartment()
    {
        return $this->hasOne(\App\Models\department_management::class, 'head_department_id');
    }
}