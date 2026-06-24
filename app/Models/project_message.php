<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class project_message extends Model
{
    protected $table = 'project_messages';

    protected $fillable = [
        'project_id',
        'user_id',
        'message',
        'file',
    ];

    public function project()
    {
        return $this->belongsTo(\App\Models\projects::class, 'project_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}