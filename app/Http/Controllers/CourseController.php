<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;

use App\Models\Course;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{

public function index()
{
    $user = auth()->user();

    $courses = $user->is_admin
        ? Course::latest()->get()
        : $user->courses()->latest()->get();

    return view('course.index', compact('courses'));
}


public function data(Request $request)
{
    // 1. Get search term
    $search = $request->input('search', '');

    // 2. Get requested page
    $page = max(1, $request->integer('page', 1));

    // 3. Set pagination size
    $perPage = 10;

    // 4. Create student query
    $query = Student::query();

    // 5. Search students
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('email', 'like', '%' . $search . '%')
              ->orWhere('phone', 'like', '%' . $search . '%');
        });
    }

    // 6. Calculate total records
    $totalStudents = $query->count();

    // 7. Calculate last page
    $lastPage = max(
        1,
        (int) ceil($totalStudents / $perPage)
    );

    // Prevent requesting a page beyond the last page
    $page = min($page, $lastPage);

    // 8. Retrieve only the requested records
    $students = $query
        ->orderBy('id')
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get();

    // 9. Return JSON
    return response()->json([
        'students' => $students,
        'current_page' => $page,
        'last_page' => $lastPage,
    ]);
}



public function search(Request $request)
{
    $search = $request->input('search', '');

    $user = $request->user();

    $courses = $user->is_admin
        ? Course::query()
        : $user->courses();

    $courses->where('name', 'like', '%' . $search . '%');

    return response()->json(
        $courses->latest()->get()
    );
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