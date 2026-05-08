<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    use HasFactory;
    protected $table = 'tbl_subjects';
    protected $fillable = [
        'subject_code',
        'subject_name',
        'archived'
    ];

    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'subject_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_subject')->withTimestamps();
    }
}
