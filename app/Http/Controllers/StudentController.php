<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show all students or a single student by ID (optional)
    public function index(?int $studentId = null)
    {
        $students = $studentId
            ? Student::whereKey($studentId)->get()
            : Student::all();

        return view('students.list', [
            'students' => $students,
            'filteredStudentId' => $studentId,
        ]);
    }
}