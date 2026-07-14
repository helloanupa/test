<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Course;
use App\Models\Registration;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with summary statistics.
     */
    public function index()
    {
        $stats = [
            'total_students'      => Student::count(),
            'active_students'     => Student::where('status', 'Active')->count(),
            'total_courses'       => Course::count(),
            'open_courses'        => Course::where('status', 'Open')->count(),
            'total_registrations' => Registration::count(),
            'enrolled'            => Registration::where('status', 'Enrolled')->count(),
            'dropped'             => Registration::where('status', 'Dropped')->count(),
        ];

        // Department-wise enrollment breakdown
        $deptStats = Registration::query()
            ->join('students', 'registrations.student_id', '=', 'students.id')
            ->where('registrations.status', 'Enrolled')
            ->selectRaw('students.department, COUNT(*) as count')
            ->groupBy('students.department')
            ->orderByDesc('count')
            ->limit(6)
            ->get();

        // Top 5 most enrolled courses
        $topCourses = Course::withCount(['registrations as enrolled_count' => function ($q) {
            $q->where('status', 'Enrolled');
        }])
        ->orderByDesc('enrolled_count')
        ->limit(5)
        ->get();

        // Recent registrations
        $recentRegistrations = Registration::with(['student', 'course'])
            ->orderByDesc('registered_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'deptStats', 'topCourses', 'recentRegistrations'));
    }
}
