<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        // Fetch basic counts for the top stat cards
        $stats = [
            'students'    => Student::count(),
            'teachers'    => Teacher::count(),
            'courses'     => Course::count(),
            'enrollments' => Enrollment::count(),
        ];

        // Fetch recent courses WITH the teacher and the enrollment count
        // This prevents the "Undefined method" or "Property" errors in the view
        $recentCourses = Course::with('teacher')
            ->withCount('enrollments') 
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentCourses'));
    }
}