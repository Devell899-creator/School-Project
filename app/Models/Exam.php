<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'class_batch_id',
        'exam_date',
        'start_time',
        'end_time',
        'room',
        'subject',
        'status'
    ];

    public function classBatch()
    {
        return $this->belongsTo(ClassBatch::class);
    }
    
}
