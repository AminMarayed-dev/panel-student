<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exam extends Model
{
    protected $fillable = ['student_id','subject','exam_type','exam_date','score','max_score','note'];
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
}

