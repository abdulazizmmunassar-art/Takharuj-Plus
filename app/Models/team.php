<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class team extends Model
{
    public $table = 'team';

    public $fillable = [
        'team_leader_id',
        'students_id'
    ];

    protected $casts = [
        
    ];

    public static array $rules = [
        'team_leader_id' => 'required',
        'students_id' => 'required',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    // قائد الفريق
        public function team_leader()
    {
        return $this->belongsTo(\App\Models\students::class, 'team_leader_id');
    }

    public function students()
    {
        return $this->belongsTo(\App\Models\students::class, 'students_id');
    }

    public function leader()
    {
        return $this->belongsTo(\App\Models\students::class, 'team_leader_id');
    }

    // ✅ إضافة مهمة (جلب اسم المستخدم مباشرة)
    public function user()
    {
        return $this->students?->User();
    }
}