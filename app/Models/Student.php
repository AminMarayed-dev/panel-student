<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Student extends Model
{
    protected $fillable = [
        'user_id','first_name','last_name','student_code',
        'grade','birth_date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }
    public function exams(): HasMany { return $this->hasMany(Exam::class); }
}
