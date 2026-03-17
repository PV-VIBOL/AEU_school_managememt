<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'teacher_id', 'video'];

    // This allows $course->teacher->name to work in the dashboard table
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    // This is for the total count of student records per course
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // This allows you to access actual Student objects directly
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }
}