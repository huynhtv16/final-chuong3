<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Course $course = null)
    {
        if ($course) {
            $enrollments = $course->enrollments()->with('student')->get();
            return view('enrollments.index', compact('course', 'enrollments'));
        } else {
            $enrollments = Enrollment::with('course', 'student')->paginate(10);
            return view('enrollments.all', compact('enrollments'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::published()->get();
        return view('enrollments.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email'
        ]);

        $student = Student::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name]
        );

        // Check if already enrolled
        if ($student->courses()->where('course_id', $request->course_id)->exists()) {
            return redirect()->back()->withErrors(['email' => 'Student is already enrolled in this course.']);
        }

        Enrollment::create([
            'course_id' => $request->course_id,
            'student_id' => $student->id
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Student enrolled successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Enrollment $enrollment)
    {
        $enrollment->load('course', 'student');
        return view('enrollments.show', compact('enrollment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enrollment $enrollment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->back()->with('success', 'Enrollment removed successfully.');
    }
}
