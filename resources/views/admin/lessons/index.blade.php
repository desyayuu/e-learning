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
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-show="show"
                     x-transition.opacity.duration.500ms
                     class="mb-4 rounded-md bg-green-100 p-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div id="lessons-list"
                 data-reorder-url="{{ route('admin.courses.lessons.reorder', $course) }}"
                 class="divide-y divide-gray-200 rounded-xl border border-gray-200 bg-white">
                @forelse ($lessons as $lesson)
                    @php
                        $badge = [
                            'ready' => 'bg-green-100 text-green-800',
                            'uploading' => 'bg-yellow-100 text-yellow-800',
                            'failed' => 'bg-red-100 text-red-800',
                        ][$lesson->video_status];
                    @endphp
                    <div class="lesson-row flex flex-wrap items-center gap-3 px-5 py-4 transition-colors"
                         data-id="{{ $lesson->id }}">
                        <button type="button"
                                class="drag-handle cursor-grab active:cursor-grabbing rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 focus:outline-none"
                                title="Geser untuk ubah urutan"
                                aria-label="Geser untuk ubah urutan">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M7 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 13a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3z" />
                            </svg>
                        </button>

                        <span class="lesson-index w-6 font-bold text-gray-500">{{ $loop->iteration }}</span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-gray-900">{{ $lesson->title }}</p>
                            @if ($lesson->video_error)
                                <p class="text-xs text-red-700">{{ $lesson->video_error }}</p>
                            @endif
                        </div>

                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ ucfirst($lesson->video_status) }}</span>

                        @php
                            $editLabel = $lesson->video_status === 'failed' ? 'Upload ulang' : 'Ubah';
                        @endphp
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.lessons.edit', $lesson) }}"
                               title="{{ $editLabel }}"
                               aria-label="{{ $editLabel }}"
                               class="rounded-md p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                </svg>
                            </a>
                            <button type="button"
                                    title="Hapus"
                                    aria-label="Hapus"
                                    @click="open = true; action = '{{ route('admin.lessons.destroy', $lesson) }}'; name = @js($lesson->title)"
                                    class="rounded-md p-1.5 text-red-500 transition hover:bg-red-50 hover:text-red-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-gray-500">No lessons in this course yet.</p>
                @endforelse
            </div>
        </div>

        <x-delete-modal title="Delete this lesson?">
            Lesson <b x-text="name"></b> and its video file will be permanently deleted.
            You cannot undo this action.
        </x-delete-modal>
    </div>

    <script>
        (() => {
            const list = document.getElementById('lessons-list');
            if (!list) return;

            const rows = () => Array.from(list.querySelectorAll('.lesson-row'));
            let draggedRow = null;
            let initialOrder = [];

            const getOrder = () => rows().map((row) => row.dataset.id);

            const renumber = () => {
                rows().forEach((row, index) => {
                    const num = row.querySelector('.lesson-index');
                    if (num) num.textContent = index + 1;
                });
            };

            const saveOrder = async () => {
                const order = getOrder();
                if (JSON.stringify(order) === JSON.stringify(initialOrder)) return;

                try {
                    const response = await fetch(list.dataset.reorderUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ order }),
                    });

                    if (!response.ok) {
                        window.location.reload();
                    }
                } catch (_) {
                    window.location.reload();
                }
            };

            list.addEventListener('pointerdown', (e) => {
                const handle = e.target.closest('.drag-handle');
                if (!handle) return;
                const row = handle.closest('.lesson-row');
                if (row) row.draggable = true;
            });

            list.addEventListener('pointerup', () => {
                rows().forEach((row) => { row.draggable = false; });
            });

            list.addEventListener('dragstart', (e) => {
                const row = e.target.closest('.lesson-row');
                if (!row) return;
                draggedRow = row;
                initialOrder = getOrder();
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.dataset.id);
                requestAnimationFrame(() => row.classList.add('opacity-50', 'bg-blue-50'));
            });

            list.addEventListener('dragover', (e) => {
                if (!draggedRow) return;
                e.preventDefault();
                const target = e.target.closest('.lesson-row');
                if (!target || target === draggedRow) return;

                const rect = target.getBoundingClientRect();
                const after = (e.clientY - rect.top) > (rect.height / 2);
                list.insertBefore(draggedRow, after ? target.nextSibling : target);
                renumber();
            });

            list.addEventListener('dragend', () => {
                if (!draggedRow) return;
                draggedRow.classList.remove('opacity-50', 'bg-blue-50');
                draggedRow.draggable = false;
                draggedRow = null;
                renumber();
                saveOrder();
            });
        })();
    </script>
</x-app-layout>