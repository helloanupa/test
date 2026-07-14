<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Display a paginated, searchable list of courses.
     */
    public function index(Request $request)
    {
        $query = Course::withCount(['registrations as enrolled_count' => function ($q) {
            $q->where('status', 'Enrolled');
        }]);

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($department = $request->input('department')) {
            $query->where('department', $department);
        }

        $sortBy  = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowedSorts = ['course_code', 'course_name', 'instructor', 'credits', 'max_students', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        $courses     = $query->paginate(15)->withQueryString();
        $departments = Course::distinct()->pluck('department')->filter()->sort()->values();

        return view('admin.courses.index', compact('courses', 'departments'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_code'  => ['required', 'string', 'max:20', 'unique:courses,course_code'],
            'course_name'  => ['required', 'string', 'max:200'],
            'description'  => ['nullable', 'string'],
            'credits'      => ['required', 'integer', 'min:1', 'max:6'],
            'max_students' => ['required', 'integer', 'min:1', 'max:500'],
            'instructor'   => ['nullable', 'string', 'max:150'],
            'schedule'     => ['nullable', 'string', 'max:200'],
            'room'         => ['nullable', 'string', 'max:50'],
            'semester'     => ['nullable', 'string', 'max:50'],
            'department'   => ['nullable', 'string', 'max:100'],
            'status'       => ['required', Rule::in(['Open', 'Closed', 'Cancelled'])],
        ]);

        $course = Course::create($validated);

        return redirect()->route('admin.courses.show', $course)
                         ->with('success', "Course {$course->course_code} created successfully.");
    }

    public function show(Course $course)
    {
        $course->load(['registrations.student']);
        $enrolledCount = $course->registrations()->where('status', 'Enrolled')->count();
        return view('admin.courses.show', compact('course', 'enrolledCount'));
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'course_code'  => ['required', 'string', 'max:20', Rule::unique('courses', 'course_code')->ignore($course->id)],
            'course_name'  => ['required', 'string', 'max:200'],
            'description'  => ['nullable', 'string'],
            'credits'      => ['required', 'integer', 'min:1', 'max:6'],
            'max_students' => ['required', 'integer', 'min:1', 'max:500'],
            'instructor'   => ['nullable', 'string', 'max:150'],
            'schedule'     => ['nullable', 'string', 'max:200'],
            'room'         => ['nullable', 'string', 'max:50'],
            'semester'     => ['nullable', 'string', 'max:50'],
            'department'   => ['nullable', 'string', 'max:100'],
            'status'       => ['required', Rule::in(['Open', 'Closed', 'Cancelled'])],
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.show', $course)
                         ->with('success', "Course {$course->course_code} updated successfully.");
    }

    public function destroy(Course $course)
    {
        $code = $course->course_code;
        $course->delete();
        return redirect()->route('admin.courses.index')
                         ->with('success', "Course {$code} has been removed.");
    }
}
