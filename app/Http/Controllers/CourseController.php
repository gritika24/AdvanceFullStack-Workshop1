<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1|max:104',
            'fee' => 'required|numeric|min:0|max:999999.99',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $courses = Course::latest()->paginate(10);
        } else {
            $courses = auth()->user()->courses()->latest()->paginate(10);
        }

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        auth()->user()->courses()->create($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    // Workshop 5: Course Search
    public function search(Request $request)
    {
        // Get the search term from the request.
        $search = $request->input('search', '');

        // Build the course query based on the user's role.
        if (auth()->user()->role === 'admin') {
            $query = Course::query();
        } else {
            $query = auth()->user()->courses();
        }

        // Search for courses whose names contain the search term.
        $courses = $query->where('name', 'like', '%' . $search . '%')->get();

        // Return matching courses as JSON.
        return response()->json($courses);
    }
}
