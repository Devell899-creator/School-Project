<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'syllabus_id',
        'title',
        'content',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function syllabus()
    {
        return $this->belongsTo(Syllabuses::class);
    }
}
