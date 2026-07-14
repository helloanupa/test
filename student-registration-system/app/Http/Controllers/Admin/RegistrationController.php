<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RegistrationsExport;

class RegistrationController extends Controller
{
    /**
     * Display all registrations with search and filters.
     */
    public function index(Request $request)
    {
        $query = Registration::with(['student', 'course'])
                              ->orderByDesc('registered_at');

        if ($search = $request->input('search')) {
            $query->whereHas('student', fn($q) => $q->search($search))
                  ->orWhereHas('course', fn($q) => $q->search($search));
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($courseId = $request->input('course_id')) {
            $query->where('course_id', $courseId);
        }

        $registrations = $query->paginate(20)->withQueryString();
        $courses       = Course::orderBy('course_code')->get(['id', 'course_code', 'course_name']);

        return view('admin.registrations.index', compact('registrations', 'courses'));
    }

    /**
     * Update a registration's status or grade.
     */
    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'status'  => ['required', Rule::in(['Enrolled', 'Dropped', 'Completed', 'Failed'])],
            'grade'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $registration->update($validated);

        return back()->with('success', 'Registration updated successfully.');
    }

    /**
     * Export registrations to Excel.
     */
    public function export(Request $request)
    {
        return Excel::download(new RegistrationsExport($request->all()), 'registrations_' . date('Y-m-d') . '.xlsx');
    }
}
