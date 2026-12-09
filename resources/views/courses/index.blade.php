<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Daftar Course</h2>
                <p class="mt-1 text-sm text-gray-500">Pilih course yang tersedia untuk mulai belajar.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if ($courses->isEmpty())
                <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-gray-500">
                    Belum ada course yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($courses as $course)
                        <div class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-[#0B63F6]">
                                        {{ $course->lessons_count }} Lesson
                                    </span>
                                </div>

                                <h3 class="mt-3 text-lg font-semibold text-gray-900">
                                    {{ $course->title }}
                                </h3>

                                @if ($course->description)
                                    <p class="mt-2 text-sm text-gray-600 line-clamp-3">
                                        {{ \Illuminate\Support\Str::limit($course->description, 120) }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="inline-flex w-full items-center justify-center rounded-lg bg-[#0B63F6] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                    Lihat Course
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
