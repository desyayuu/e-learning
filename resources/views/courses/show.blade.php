<x-app-layout>
    <div class="p-8">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('courses.index') }}" class="hover:underline">Course</a> / {{ $course->title }}
            </p>
            <h2 class="mt-1 text-xl font-semibold text-gray-800">{{ $course->title }}</h2>
        </div>
    </div>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Video / Active Lesson -->
                <div class="lg:col-span-2 rounded-xl border border-gray-200 bg-white p-6">
                    @if ($activeLesson)
                        <h3 class="text-lg font-semibold text-gray-900">{{ $activeLesson->title }}</h3>

                        @if ($activeLesson->video_status === 'ready' && $activeLesson->video_path)
                            <div class="mt-4 overflow-hidden rounded-lg bg-black">
                                <video
                                    controls
                                    class="w-full"
                                    src="{{ route('courses.lessons.video', [$course, $activeLesson->id]) }}"
                                >
                                     Browser Anda tidak mendukung pemutar video.
                                </video>
                            </div>
                        @else
                            <div class="mt-4 rounded-lg border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-sm text-gray-500">
                                Video untuk lesson ini belum tersedia.
                            </div>
                        @endif

                        @if ($activeLesson->description)
                            <p class="mt-4 text-sm text-gray-600 whitespace-pre-line">{{ $activeLesson->description }}</p>
                        @endif
                    @else
                        <p class="py-8 text-center text-sm text-gray-500">Belum ada lesson pada course ini.</p>
                    @endif
                </div>

                <!-- Lesson List -->
                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <h3 class="px-2 pb-3 text-sm font-semibold uppercase tracking-wide text-gray-500 border-b border-gray-100">
                        Daftar Lesson ({{ $lessons->count() }})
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
                            <p class="px-2 py-4 text-sm text-gray-500">Belum ada lesson.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
