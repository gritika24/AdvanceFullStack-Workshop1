<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($id)
            ],

            'phone' => 'required|string|max:20',

            'address' => 'required|string|max:500',

            'date_of_birth' => 'required|date|before:today',
        ];
    }

    // Workshop 5: Display the Students page.
    public function index()
    {
        return view('students.index');
    }

    // Workshop 5: Fetch, search and paginate students.
    public function data(Request $request)
    {
        // Get the search term and current page.
        $search = $request->input('search', '');
        $page = (int) $request->input('page', 1);

        // Build the student query.
        $query = Student::query();

        // Search by student name or email.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Get the total number of matching students.
        $total = $query->count();

        // Calculate the total number of pages.
        $perPage = 10;
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Make sure the requested page is valid.
        $page = max(1, min($page, $lastPage));

        // Fetch students for the current page.
        $students = $query->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return the student data as JSON.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student->id));

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
