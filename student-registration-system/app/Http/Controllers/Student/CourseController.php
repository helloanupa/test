<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Browse all available courses.
     */
    public function index(Request $request)
    {
        $student = Auth::user(); // or session-based student lookup

        $query = Course::withCount(['registrations as enrolled_count' => function ($q) {
            $q->where('status', 'Enrolled');
        }]);

        // Filter only open courses
        $query->where('status', 'Open');

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($department = $request->input('department')) {
            $query->where('department', $department);
        }

        // Sorting
        $sortBy  = $request->input('sort_by', 'course_code');
        $sortDir = $request->input('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $courses     = $query->paginate(12)->withQueryString();
        $departments = Course::distinct()->pluck('department')->filter()->sort()->values();

        // Get IDs of courses the student is already enrolled in
        $enrolledIds = Registration::byStudent($student->id)
                                   ->enrolled()
                                   ->pluck('course_id')
                                   ->toArray();

        return view('student.courses.index', compact('courses', 'departments', 'enrolledIds'));
    }

    /**
     * View details of a single course.
     */
    public function show(Course $course)
    {
        $student     = Auth::user();
        $isEnrolled  = Registration::where('student_id', $student->id)
                                   ->where('course_id', $course->id)
                                   ->where('status', 'Enrolled')
                                   ->exists();
        $enrolledCount = $course->registrations()->where('status', 'Enrolled')->count();

        return view('student.courses.show', compact('course', 'isEnrolled', 'enrolledCount'));
    }

    /**
     * Register the student for a course.
     */
    public function register(Request $request, Course $course)
    {
        $student = Auth::user();

        // Validations
        if ($course->status !== 'Open') {
            return back()->with('error', 'This course is not open for registration.');
        }

        $alreadyEnrolled = Registration::where('student_id', $student->id)
                                       ->where('course_id', $course->id)
                                       ->where('status', 'Enrolled')
                                       ->exists();

        if ($alreadyEnrolled) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        $enrolledCount = $course->registrations()->where('status', 'Enrolled')->count();
        if ($enrolledCount >= $course->max_students) {
            return back()->with('error', 'This course is full. No slots available.');
        }

        Registration::create([
            'student_id'    => $student->id,
            'course_id'     => $course->id,
            'status'        => 'Enrolled',
            'registered_at' => now(),
        ]);

        return back()->with('success', "Successfully registered for {$course->course_code}: {$course->course_name}.");
    }

    /**
     * Drop a registered course.
     */
    public function drop(Course $course)
    {
        $student = Auth::user();

        $registration = Registration::where('student_id', $student->id)
                                    ->where('course_id', $course->id)
                                    ->where('status', 'Enrolled')
                                    ->firstOrFail();

        $registration->update(['status' => 'Dropped']);

        return redirect()->route('student.registrations.index')
                         ->with('success', "You have dropped {$course->course_code}: {$course->course_name}.");
    }

    /**
     * Show the student's registered courses.
     */
    public function myRegistrations()
    {
        $student = Auth::user();

        $registrations = Registration::with('course')
                                     ->byStudent($student->id)
                                     ->orderByDesc('registered_at')
                                     ->get();

        $totalCredits = $registrations->where('status', 'Enrolled')
                                      ->sum(fn($r) => $r->course->credits ?? 0);

        return view('student.registrations.index', compact('registrations', 'totalCredits'));
    }

    /**
     * Show registration summary for the student.
     */
    public function summary()
    {
        $student = Auth::user();

        $registrations = Registration::with('course')
                                     ->byStudent($student->id)
                                     ->get();

        $enrolled   = $registrations->where('status', 'Enrolled');
        $dropped    = $registrations->where('status', 'Dropped');
        $completed  = $registrations->where('status', 'Completed');
        $totalCredits = $enrolled->sum(fn($r) => $r->course->credits ?? 0);

        return view('student.summary', compact('student', 'enrolled', 'dropped', 'completed', 'totalCredits'));
    }
}
