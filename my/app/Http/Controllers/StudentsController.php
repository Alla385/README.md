<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentsController extends Controller
{
    public function index()
    {
        // Загружаем студентов вместе с их городами
        $students = Student::with('city')->orderByDesc('created_at')->paginate(5);
        $students->withPath('/students'); // <--- Исправляет пагинацию в Codespaces
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $cities = City::all();
        return view('students.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:students',
            'phone' => 'required|digits:10|unique:students,phone',
            'address' => 'required|string|min:2|max:255',
            'city_id' => 'required|exists:cities,id',
        ]);

        Student::create($request->all());
        return redirect('/students')->with('success', 'Student created successfully');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $cities = City::all();
        return view('students.edit', compact('student', 'cities'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => ['required', 'email', Rule::unique('students', 'email')->ignore($student->id)],
            'phone' => ['required', 'digits:10', Rule::unique('students', 'phone')->ignore($student->id)],
            'address' => 'required|string|min:2|max:255',
            'city_id' => 'required|exists:cities,id',
        ]);

        $student->update($request->all());
        return redirect('/students')->with('success', 'Student updated successfully');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect('/students')->with('success', 'Student deleted successfully');
    }
}