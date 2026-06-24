<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class advertisements extends Model
{
    public $table = 'advertisements';

    public $fillable = [
        'title',
        'details',
        'image',
        'status',
        'sort_id'
    ];

    protected $casts = [
        'title' => 'string',
        'details' => 'string',
        'image' => 'string',
        'status' => 'boolean'
    ];

    public static array $rules = [
        'title' => 'required|string|max:255',
        'details' => 'required|string|max:65535',
        'image' => 'required|string|max:255',
        'status' => 'required|boolean',
        'sort_id' => 'required',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    
}
