<x-app-layout>
    <div class="p-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">
                    <a href="{{ route('admin.courses.index') }}" class="hover:underline">Course</a> > {{ $course->title }}
                </p>
                <h2 class="text-xl font-semibold text-gray-800">Lesson</h2>
            </div>
            <a href="{{ route('admin.courses.lessons.create', $course) }}"
               class="rounded-xl bg-[#0B63F6] px-4 py-2 text-sm font-semibold text-white hover:bg-[#3780F9]">
                + Add Lesson
            </a>
        </div>
    </div>

    <div class="py-8" x-data="{ open: false, action: '', name: '' }">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-100 p-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <div class="divide-y divide-gray-200 rounded-xl border border-gray-200 bg-white">
                @forelse ($lessons as $lesson)
                    @php
                        $badge = [
                            'ready' => 'bg-green-100 text-green-800',
                            'uploading' => 'bg-yellow-100 text-yellow-800',
                            'failed' => 'bg-red-100 text-red-800',
                        ][$lesson->video_status];
                    @endphp
                    <div class="flex flex-wrap items-center gap-3 px-5 py-4">
                        <span class="w-6 font-bold text-gray-500">{{ $loop->iteration }}</span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-gray-900">{{ $lesson->title }}</p>
                            @if ($lesson->video_error)
                                <p class="text-xs text-red-700">{{ $lesson->video_error }}</p>
                            @endif
                        </div>

                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ ucfirst($lesson->video_status) }}</span>

                        <!-- <form method="POST" action="{{ route('admin.lessons.move', [$lesson, 'up']) }}">
                            @csrf
                            <button @disabled($loop->first)
                                    class="rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40">Naik</button>
                        </form>
                        <form method="POST" action="{{ route('admin.lessons.move', [$lesson, 'down']) }}">
                            @csrf
                            <button @disabled($loop->last)
                                    class="rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40">Turun</button>
                        </form> -->

                        <a href="{{ route('admin.lessons.edit', $lesson) }}"
                           class="rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            {{ $lesson->video_status === 'failed' ? 'Upload ulang' : 'Ubah' }}
                        </a>
                        <button type="button"
                                @click="open = true; action = '{{ route('admin.lessons.destroy', $lesson) }}'; name = @js($lesson->title)"
                                class="rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-gray-500">Belum ada lesson di course ini.</p>
                @endforelse
            </div>
        </div>

        <x-delete-modal title="Hapus lesson ini?">
            Lesson <b x-text="name"></b> beserta file videonya akan dihapus permanen.
            Tindakan ini tidak dapat dibatalkan.
        </x-delete-modal>
    </div>
</x-app-layout>