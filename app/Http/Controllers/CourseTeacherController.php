<?php

namespace App\Http\Controllers;

use App\Models\CourseTeacher;
use Illuminate\Http\Request;

class CourseTeacherController extends Controller
{
    public function index()
    {
        return response()->json(CourseTeacher::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $courseTeacher = CourseTeacher::create($request->all());
        return response()->json($courseTeacher, 201);
    }

    public function show(CourseTeacher $courseTeacher)
    {
        return response()->json($courseTeacher, 200);
    }

    public function update(Request $request, CourseTeacher $courseTeacher)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $courseTeacher->update($request->all());
        return response()->json($courseTeacher, 200);
    }

    public function destroy(CourseTeacher $courseTeacher)
    {
        $courseTeacher->delete();
        return response()->json(['message' => 'Asignación eliminada correctamente'], 200);
    }
}