<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    private function baseQuery(Request $request)
    {
        $user = $request->user();

        return $user->is_admin ? Course::query() : $user->courses();
    }

    // Normal users can only reach their own courses (404 otherwise).
    private function accessible(Request $request, $id): Course
    {
        return $this->baseQuery($request)->where('courses.id', $id)->firstOrFail();
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'duration' => 'required|string|max:100',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string|max:50',
        ];
    }

    public function index(Request $request)
    {
        $courses = $this->baseQuery($request)->latest('courses.created_at')->get();

        return view('courses.list', compact('courses'));
    }

    public function search(Request $request)
    {
        // Extract the search parameter.
        $search = trim((string) $request->query('search', ''));

        // Admins search all courses, normal users only their own.
        $query = $this->baseQuery($request);

        // Name contains the search term.
        if ($search !== '') {
            $query->where('courses.name', 'like', '%' . $search . '%');
        }

        return response()->json($query->latest('courses.created_at')->get());
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $course = Course::create($request->validate($this->rules()));
        $request->user()->courses()->attach($course->id);

        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    public function show(Request $request, $id)
    {
        return view('courses.show', ['course' => $this->accessible($request, $id)]);
    }

    public function edit(Request $request, $id)
    {
        return view('courses.edit', ['course' => $this->accessible($request, $id)]);
    }

    public function update(Request $request, $id)
    {
        $course = $this->accessible($request, $id);
        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Request $request, $id)
    {
        $this->accessible($request, $id)->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }
}
