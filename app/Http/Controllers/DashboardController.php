<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolYear;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $activeYear = SchoolYear::where('is_active', true)->first();
        $coursesCount = Course::count();
        return view('dashboard.index', compact('totalStudents','activeYear','coursesCount'));
    }
}
