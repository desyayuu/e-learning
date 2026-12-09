<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminLessonTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_store_lesson_with_video_and_delete_course_with_lessons(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $course = Course::create([
            'created_by' => $admin->id,
            'title' => 'Course Uji',
            'description' => 'Deskripsi',
            'status' => 'published',
        ]);

        $video = UploadedFile::fake()->create('intro.mp4', 100, 'video/mp4');

        $response = $this->actingAs($admin)
            ->postJson(route('admin.courses.lessons.store', $course), [
                'title' => 'Lesson 1',
                'description' => 'Materi awal',
                'video' => $video,
            ]);

        $response->assertOk()
            ->assertJsonStructure(['redirect']);

        $lesson = Lesson::where('course_id', $course->id)->first();
        $this->assertNotNull($lesson);
        $this->assertNotEmpty($lesson->id);
        $this->assertSame('ready', $lesson->video_status);
        $this->assertNotNull($lesson->video_path);
        Storage::disk('local')->assertExists($lesson->video_path);

        $videoPath = $lesson->video_path;

        $this->actingAs($admin)
            ->delete(route('admin.courses.destroy', $course))
            ->assertRedirect(route('admin.courses.index'));

        $this->assertSoftDeleted('m_course', ['id' => $course->id]);
        Storage::disk('local')->assertMissing($videoPath);
    }
}
