<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionPaper extends Model
{
    use HasFactory;

    protected $fillable = ['exam_id', 'title', 'file_path', 'instructions', 'status'];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
