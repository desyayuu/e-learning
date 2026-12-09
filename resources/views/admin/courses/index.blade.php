<x-app-layout>
        <div class="flex p-8 items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Manage Course</h2>
            <a href="{{ route('admin.courses.create') }}"
               class="rounded-xl bg-[#0B63F6] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-400">
                + Add Course
            </a>
        </div>

    <div x-data="{ open: false, action: '', name: '' }">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div x-data="{ show: true }"
                    x-init="setTimeout(() => show = false, 3000)"
                    x-show="show"
                    x-transition.opacity.duration.500ms
                    class="mb-4 rounded-md bg-green-100 p-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-5 py-3">Title</th>
                            <th class="px-5 py-3">Lesson</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($courses as $course)
                            <tr>
                                <td class="px-5 py-4 font-semibold text-gray-900">{{ $course->title }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $course->lessons_count }}</td>
                                <td class="px-5 py-4">
                                    @if ($course->status === 'published')
                                        <span class="rounded-full bg-[#0B63F6] px-2.5 py-1 text-xs font-semibold text-white">Published</span>
                                    @else
                                        <span class="rounded-full bg-gray-200 px-2.5 py-1 text-xs font-semibold text-gray-700">Draft</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.courses.lessons.index', $course) }}"
                                           title="Lesson"
                                           aria-label="Lesson"
                                           class="rounded-md p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.courses.edit', $course) }}"
                                           title="Ubah"
                                           aria-label="Ubah"
                                           class="rounded-md p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                            </svg>
                                        </a>
                                        <button type="button"
                                                title="Hapus"
                                                aria-label="Hapus"
                                                @click="open = true; action = '{{ route('admin.courses.destroy', $course) }}'; name = @js($course->title)"
                                                class="rounded-md p-1.5 text-red-500 transition hover:bg-red-50 hover:text-red-700">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-500">Belum ada course.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $courses->links() }}</div>
        </div>

        <x-delete-modal title="Hapus course ini?">
            Course <b x-text="name"></b> beserta semua lesson dan file videonya akan dihapus permanen.
            Tindakan ini tidak dapat dibatalkan.
        </x-delete-modal>
    </div>
</x-app-layout>