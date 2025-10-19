<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'class_batch_id',
        'subject_id',
        'day',
        'start_time',
        'end_time',
    ];

    public function classBatch() {
        return $this->belongsTo(ClassBatch::class);
    }

    public function subject() {
        return $this->belongsTo(Subject::class);
    }

}
