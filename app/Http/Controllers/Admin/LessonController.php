<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons;

        return view('admin.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('admin.lessons.form', ['course' => $course, 'lesson' => null]);
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'video' => $this->videoRules(required: true),
        ]);

        $lesson = $course->lessons()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'position' => ($course->lessons()->max('position') ?? 0) + 1,
            'video_status' => 'uploading',
        ]);

        $this->storeVideo($lesson, $request->file('video'));

        return $this->done($request, $course, 'New Lesson added successfully.');
    }

    public function edit(Lesson $lesson)
    {
        return view('admin.lessons.form', ['course' => $lesson->course, 'lesson' => $lesson]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'video' => $this->videoRules(required: false),
        ]);

        $lesson->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        if ($request->hasFile('video')) {
            $this->storeVideo($lesson, $request->file('video'));
        }

        return $this->done($request, $lesson->course, 'Lesson updated successfully.');
    }

    public function destroy(Lesson $lesson)
    {
        $course = $lesson->course;
        $lesson->delete(); // file video ikut dihapus lewat event deleting di model

        return redirect()->route('admin.courses.lessons.index', $course)
            ->with('status', 'Lesson successfully deleted');
    }

    public function move(Lesson $lesson, string $direction)
    {
        $neighbor = Lesson::where('course_id', $lesson->course_id)
            ->when(
                $direction === 'up',
                fn ($q) => $q->where('position', '<', $lesson->position)->orderByDesc('position'),
                fn ($q) => $q->where('position', '>', $lesson->position)->orderBy('position')
            )
            ->first();

        if ($neighbor) {
            DB::transaction(function () use ($lesson, $neighbor) {
                [$a, $b] = [$lesson->position, $neighbor->position];
                $lesson->update(['position' => $b]);
                $neighbor->update(['position' => $a]);
            });
        }

        return back();
    }

    public function reorder(Request $request, Course $course)
    {
        $data = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['required', 'string'],
        ]);

        $validIds = $course->lessons()->pluck('id')->all();
        $order = array_values(array_unique(array_intersect($data['order'], $validIds)));

        foreach ($validIds as $id) {
            if (! in_array($id, $order, true)) {
                $order[] = $id;
            }
        }

        DB::transaction(function () use ($course, $order) {
            foreach ($order as $index => $lessonId) {
                $course->lessons()
                    ->where('id', $lessonId)
                    ->update(['position' => $index + 1]);
            }
        });

        return response()->json(['status' => 'ok']);
    }

    private function videoRules(bool $required): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'mimetypes:video/mp4,video/webm',
            'max:204800', // 200 MB (dalam KB)
        ];
    }

    private function storeVideo(Lesson $lesson, UploadedFile $file): void
    {
        $oldPath = $lesson->video_path;
        $meta = [
            'video_original_name' => $file->getClientOriginalName(),
        ];

        $lesson->update(['video_status' => 'uploading', 'video_error' => null]);

        try {
            $path = $file->store("videos/{$lesson->course_id}", 'local'); // private storage

            if (! $path) {
                throw new \RuntimeException('File video gagal disimpan.');
            }

            $lesson->update($meta + [
                'video_path' => $path,
                'video_status' => 'ready',
                'video_error' => null,
            ]);

            if ($oldPath) {
                Storage::disk('local')->delete($oldPath);
            }
        } catch (\Throwable $e) {
            report($e);
            $lesson->update([
                'video_status' => $oldPath ? 'ready' : 'failed',
                'video_error' => Str::limit($e->getMessage(), 250),
            ]);
        }
    }

    private function done(Request $request, Course $course, string $message)
    {
        $url = route('admin.courses.lessons.index', $course);

        if ($request->expectsJson()) {
            session()->flash('status', $message);

            return response()->json(['redirect' => $url]);
        }

        return redirect($url)->with('status', $message);
    }
}