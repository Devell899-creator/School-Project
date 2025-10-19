<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'qualification', 'designation', 'specialization'
    ];

    public function batches()
    {
        return $this->belongsToMany(ClassBatch::class, 'class_batch_teacher')
                    ->withPivot('subject')
                    ->withTimestamps();
    }

    public function attendances()
    {
       return $this->hasMany(TeacherAttendance::class);
    }

}
