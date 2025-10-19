<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'from_class_batch_id',
        'to_class_batch_id',
        'promotion_date',
        'remarks',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function fromBatch()
    {
        return $this->belongsTo(ClassBatch::class, 'from_class_batch_id');
    }

    public function toBatch()
    {
        return $this->belongsTo(ClassBatch::class, 'to_class_batch_id');
    }
}
