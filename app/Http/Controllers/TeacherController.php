<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::query();
        if($request->search){
            $query->where('name','like','%'.$request->search.'%')
                  ->orWhere('email','like','%'.$request->search.'%');
        }
        $teachers = $query->latest()->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:teachers,email',
            'phone'=>'required'
        ]);
        Teacher::create($request->all());
        return redirect()->route('teachers.index')->with('success','Teacher created');
    }

    // satisfy route resource but redirect back
    public function edit(Teacher $teacher)
    {
        return redirect()->route('teachers.index');
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'required'
        ]);
        $teacher->update($request->all());
        return redirect()->route('teachers.index')->with('success','Teacher updated');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success','Teacher deleted');
    }
}