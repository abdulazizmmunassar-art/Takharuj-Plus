<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class colleges extends Model
{
    public $table = 'colleges';

    public $fillable = [
        'name',
        'status'
    ];

    protected $casts = [
        'name' => 'string',
        'status' => 'boolean'
    ];

    public static array $rules = [
        'name' => 'required|string|max:255',
        'status' => 'required|boolean',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];
    public function departments()
    {
        return $this->hasMany(\App\Models\department_management::class, 'colleges_id');
    }
        
}
