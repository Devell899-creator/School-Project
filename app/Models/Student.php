<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
    'first_name',
    'last_name',
    'email',
    'phone',
    'dob',
    'gender',
    'class_batch_id',
    'admission_date',
    'registration_number',
     ];


    public function classBatch()
    {
        return $this->belongsTo(ClassBatch::class);
    }
}
