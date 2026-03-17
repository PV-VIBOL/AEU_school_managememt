<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();
        if($request->search){
            $query->where('name','like','%'.$request->search.'%')
                  ->orWhere('email','like','%'.$request->search.'%');
        }
        $students = $query->latest()->paginate(10);
        return view('student.index', compact('students'));
    }

    public function edit(Student $student)
    {
        return redirect()->route('students.index');
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            // FIXED: changed 'students' to 'student'
            'email' => 'required|email|unique:student,email,' . $student->id,
            'phone' => 'required'
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            // FIXED: changed 'students' to 'student'
            'email'=>'required|email|unique:student,email',
            'phone'=>'required'
        ]);
        
        Student::create($request->all());
        return redirect()->route('students.index')->with('success','Student created successfully');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success','Student deleted successfully');
    }
}