<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;

use App\Models\Course;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{

public function index(Request $request)
{
    if ($request->user()->role === 'admin') {

        $courses = Course::latest()->get();

    } else {

        $courses = $request->user()
                           ->courses()
                           ->latest()
                           ->get();
    }

    return view('course.index', compact('courses'));
}


public function create()
{
return view('course.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'required|boolean',
    ]);

    $course = $request->user()->courses()->create($validated);

    return redirect()
        ->route('courses.index')
        ->with('success', "Course {$course->name} created successfully!");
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

    $validated = $request->validate([
        'course_name' => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    $course->update($validated);

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course updated successfully.');
}

public function destroy(Course $course)
{
    Gate::authorize('manage-course', $course);

    $course->delete();

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course deleted successfully.');
}

private function rules(): array
{
return [
'name' => 'required|string|max:255',
'description' => 'nullable|string',
'duration' => 'required|integer|min:1',
'fee' => 'required|numeric|min:0',
'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
'is_active' => 'boolean',
];
}
}