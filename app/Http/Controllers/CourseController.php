<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('teacher');
        if($request->search){
            $query->where('title','like','%'.$request->search.'%')
                  ->orWhereHas('teacher', fn($q)=> $q->where('name','like','%'.$request->search.'%'));
        }
        $courses = $query->paginate(10);
        $teachers = Teacher::all();
        return view('courses.index', compact('courses','teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'teacher_id'=>'required|exists:teachers,id',
            'video'=>'nullable|mimes:mp4|max:50000'
        ]);
        $videoPath = $request->hasFile('video') ? $request->file('video')->store('videos','public') : null;
        Course::create(array_merge($request->only('title','description','teacher_id'), ['video'=>$videoPath]));
        return redirect()->back()->with('success','Course created');
    }

    public function destroy(Course $course)
    {
        if($course->video) Storage::disk('public')->delete($course->video);
        $course->delete();
        return redirect()->back()->with('success','Course deleted');
    }
}