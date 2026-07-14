<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a paginated, searchable list of students.
     */
    public function index(Request $request)
    {
        $query = Student::withCount('registrations');

        // Search
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by department
        if ($department = $request->input('department')) {
            $query->where('department', $department);
        }

        // Sorting
        $sortBy  = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowedSorts = ['student_id', 'first_name', 'last_name', 'email', 'department', 'year_level', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        $students    = $query->paginate(15)->withQueryString();
        $departments = Student::distinct()->pluck('department')->filter()->sort()->values();

        return view('admin.students.index', compact('students', 'departments'));
    }

    /**
     * Show form to create a new student.
     */
    public function create()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'    => ['required', 'string', 'max:20', 'unique:students,student_id', 'regex:/^STU-\d{4}-\d{3}$/'],
            'first_name'    => ['required', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email', 'max:150', 'unique:students,email'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender'        => ['nullable', Rule::in(['Male', 'Female', 'Other'])],
            'address'       => ['nullable', 'string', 'max:500'],
            'department'    => ['nullable', 'string', 'max:100'],
            'year_level'    => ['nullable', 'integer', 'min:1', 'max:5'],
            'status'        => ['required', Rule::in(['Active', 'Inactive', 'Graduated', 'Suspended'])],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student = Student::create($validated);

        return redirect()->route('admin.students.show', $student)
                         ->with('success', "Student {$student->full_name} created successfully.");
    }

    /**
     * Display a specific student.
     */
    public function show(Student $student)
    {
        $student->load(['registrations.course']);
        return view('admin.students.show', compact('student'));
    }

    /**
     * Show form to edit a student.
     */
    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update a student.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id'    => ['required', 'string', 'max:20', Rule::unique('students', 'student_id')->ignore($student->id), 'regex:/^STU-\d{4}-\d{3}$/'],
            'first_name'    => ['required', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'email'         => ['required', 'email', 'max:150', Rule::unique('students', 'email')->ignore($student->id)],
            'phone'         => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender'        => ['nullable', Rule::in(['Male', 'Female', 'Other'])],
            'address'       => ['nullable', 'string', 'max:500'],
            'department'    => ['nullable', 'string', 'max:100'],
            'year_level'    => ['nullable', 'integer', 'min:1', 'max:5'],
            'status'        => ['required', Rule::in(['Active', 'Inactive', 'Graduated', 'Suspended'])],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($validated);

        return redirect()->route('admin.students.show', $student)
                         ->with('success', "Student {$student->full_name} updated successfully.");
    }

    /**
     * Delete (soft-delete) a student.
     */
    public function destroy(Student $student)
    {
        $name = $student->full_name;
        $student->delete();
        return redirect()->route('admin.students.index')
                         ->with('success', "Student {$name} has been removed.");
    }
}
