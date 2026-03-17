<?php

namespace App\Http\Controllers;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with('student','course');
        if($request->search){
            $query->whereHas('student', fn($q)=> $q->where('name','like','%'.$request->search.'%'))
                  ->orWhereHas('course', fn($q)=> $q->where('title','like','%'.$request->search.'%'));
        }
        $enrollments = $query->latest()->paginate(10);
        $students = Student::all();
        $courses = Course::all();
        return view('enrollments.index', compact('enrollments','students','courses'));
    }

public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required',
        'course_id' => 'required'
    ]);

    Enrollment::create($request->all());

    // CHANGE THIS: Instead of return response()->json(...);
    // Use a redirect to stay on the visual page:
    return redirect()->back()->with('success', 'Enrollment successful!');
}

    // Prevents the JSON view when clicking "Edit" URLs
    public function edit(Enrollment $enrollment)
    {
        return redirect()->route('enrollments.index');
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'student_id' => 'required|exists:student,id',
            'course_id' => 'required|exists:courses,id'
        ]);

        $enrollment->update($request->all());

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully!');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('enrollments.index')->with('success', 'Enrollment deleted');
    }
}