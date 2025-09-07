<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $primaryKey = 'teacher_id';

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'email',
        'phone',
        'department',
        'hire_date',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'teacher_id', 'teacher_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id', 'teacher_id');
    }
}