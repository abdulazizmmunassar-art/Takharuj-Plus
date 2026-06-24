<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class graduation_projects extends Model
{
    public $table = 'graduation_projects';

    public $fillable = [
        'name',
        'details',
        'file'
    ];

    protected $casts = [
        'name' => 'string',
        'details' => 'string',
        'file' => 'string'
    ];

    public static array $rules = [
        'name' => 'required|string|max:255',
        'details' => 'required|string|max:65535',
        'file' => 'required|string|max:255',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    
}
