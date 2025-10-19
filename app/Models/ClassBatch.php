<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassBatch extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'year', 'semester', 'course_id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'class_batch_teacher')
                    ->withPivot('subject')
                    ->withTimestamps();
    }

}
