<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('status', 'published')
            ->withCount('lessons')
            ->latest()
            ->paginate(9);

        return view('courses.index', compact('courses'));
    }

    public function show(Request $request, Course $course)
    {
        abort_unless($course->status === 'published', 404);

        $lessons = $course->lessons()->get();
        $activeLesson = $request->filled('lesson')
            ? $lessons->firstWhere('id', $request->string('lesson')->toString())
            : $lessons->first();

        $activeLesson ??= $lessons->first();

        return view('courses.show', compact('course', 'lessons', 'activeLesson'));
    }

    public function video(Course $course, string $lesson)
    {
        abort_unless($course->status === 'published', 404);

        $lessonModel = $course->lessons()->where('id', $lesson)->firstOrFail();

        abort_unless(
            $lessonModel->video_status === 'ready'
            && $lessonModel->video_path
            && Storage::disk('local')->exists($lessonModel->video_path),
            404
        );

        return response()->file(Storage::disk('local')->path($lessonModel->video_path));
    }
}
