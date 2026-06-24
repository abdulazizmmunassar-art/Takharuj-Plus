<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supervisor extends Model
{
    public $table = 'supervisor';

    public $fillable = [
        'users_id',
        'name',
           'colleges_id',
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
}
