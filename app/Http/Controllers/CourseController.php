<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = $request->user()->courses;
        }

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $search = $request->string('search')->toString();
        $query = $request->user()->role === 'admin' ? Course::query() : $request->user()->courses();

        return response()->json($query->where('name', 'like', '%'.$search.'%')->latest()->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('course.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules($course)));

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully');
    }

    private function rules(?Course $course = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('courses', 'name')->ignore($course?->id)],
            'description' => 'required|string|max:500',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|decimal:2',
            'difficulty' => 'required|in:EASY,MEDIUM,HARD',
            'is_active' => 'required|boolean',
        ];
    }
}
