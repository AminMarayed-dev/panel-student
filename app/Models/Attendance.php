<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'student_id','date','status','note'
    ];

    public const PRESENT = 1;
    public const ABSENT  = 2;
    public const LATE    = 3;
    public const EXCUSED = 4;

    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
}
