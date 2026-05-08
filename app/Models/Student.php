<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Student extends Model
{
    use HasFactory;
    protected $table = 'tbl_students';
    protected $fillable = [
        'user_id',
        'class_id',
        'name',
        'student_number',
        'gender',
        'date_of_birth',
        'photo',
        'archived'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function classRoom()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subject')->withTimestamps();
    }
}
