<x-app-layout>
    <div class="p-8">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('courses.index') }}" class="hover:underline">Course</a> / {{ $course->title }}
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">{{ $course->title }}</h2>
        </div>
    </div>

    <div class="px-8 pb-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
            <!-- Video / Active Lesson -->
            <div class="lg:col-span-8 xl:col-span-9 rounded-xl border border-gray-200 bg-white p-6">
                @if ($activeLesson)
                    <h3 class="text-lg font-semibold text-gray-900">{{ $activeLesson->title }}</h3>

                    @if ($activeLesson->video_status === 'ready' && $activeLesson->video_path)
                        <div class="mt-4 aspect-video w-full overflow-hidden rounded-lg bg-black">
                            <video
                                controls
                                class="h-full w-full object-contain"
                                src="{{ route('courses.lessons.video', [$course, $activeLesson->id]) }}"
                            >
                                Your browser doesn't support video playback
                            </video>
                        </div>
                    @else
                        <div class="mt-4 aspect-video w-full flex items-center justify-center rounded-lg border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-sm text-gray-500">
                            No video available for this lesson yet
                        </div>
                    @endif

                    @if ($activeLesson->description)
                        <p class="mt-4 text-sm text-gray-600 whitespace-pre-line">{{ $activeLesson->description }}</p>
                    @endif
                @else
                    <p class="py-8 text-center text-sm text-gray-500">No lessons in this course yet.</p>
                @endif
            </div>

            <!-- Lesson List -->
            <div class="lg:col-span-4 xl:col-span-3 rounded-xl border border-gray-200 bg-white p-4">
                    <h3 class="px-2 pb-3 text-sm font-semibold uppercase tracking-wide text-gray-500 border-b border-gray-100">
                        All Lessons ({{ $lessons->count() }})
                    </h3>

                    <div class="mt-3 space-y-2">
                        @forelse ($lessons as $lesson)
                            @php
                                $isActive = $activeLesson && $activeLesson->id === $lesson->id;
                            @endphp
                            <a
                                href="{{ route('courses.show', ['course' => $course, 'lesson' => $lesson->id]) }}"
                                class="flex items-start gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ $isActive ? 'bg-[#0B63F6] text-white' : 'text-gray-700 hover:bg-gray-100' }}"
                            >
                                <span class="font-semibold {{ $isActive ? 'text-white' : 'text-gray-400' }}">{{ $loop->iteration }}.</span>
                                <span class="font-medium">{{ $lesson->title }}</span>
                            </a>
                        @empty
                            <p class="px-2 py-4 text-sm text-gray-500">No lessons yet.</p>
                        @endforelse
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>
