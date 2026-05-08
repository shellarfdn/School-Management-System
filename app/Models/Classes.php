<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Classes extends Model
{
    use HasFactory;
    protected $table = 'tbl_classes';
    protected $fillable = [
        'class_name',
        'archived'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

}
