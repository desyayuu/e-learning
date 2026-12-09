<x-app-layout>
    <div class="p-8">
        <div>
            <p class="text-sm text-gray-500">{{ $course->title }}</p>
            <h2 class="text-xl font-semibold text-gray-800">{{ $lesson ? 'Edit Lesson' : 'Add Lesson' }}</h2>
        </div>
    </div>

    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <form id="lesson-form" method="POST" enctype="multipart/form-data"
                  action="{{ $lesson ? route('admin.lessons.update', $lesson) : route('admin.courses.lessons.store', $course) }}"
                  class="space-y-5 rounded-xl border border-gray-200 bg-white p-6">
                @csrf
                @if ($lesson) @method('PUT') @endif

                <div id="form-errors" class="hidden rounded-md bg-red-100 p-3 text-sm text-red-800"></div>

                <div>
                    <x-input-label for="title" value="Judul" />
                    <x-text-input id="title" name="title" class="mt-1 block w-full"
                                  :value="old('title', $lesson?->title)" required />
                </div>

                <div>
                    <x-input-label for="description" value="Deskripsi" />
                    <textarea id="description" name="description" rows="4"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $lesson?->description) }}</textarea>
                </div>

                @if ($lesson && $lesson->video_original_name)
                    <div>
                        <x-input-label value="Video saat ini" />
                        <div class="mt-1 flex items-center justify-between rounded-md border border-gray-200 bg-gray-50 px-4 py-3 text-sm">
                            <span>
                                {{ $lesson->video_original_name }}
                                @if ($lesson->video_size)
                                    · {{ number_format($lesson->video_size / 1048576, 1) }} MB
                                @endif
                            </span>
                            <span class="rounded-full bg-gray-200 px-2.5 py-1 text-xs font-semibold">{{ ucfirst($lesson->video_status) }}</span>
                        </div>
                    </div>
                @endif

                <div>
                    <x-input-label for="video" :value="$lesson ? 'Ganti video (opsional)' : 'File video'" />
                    <input id="video" name="video" type="file" accept="video/mp4,video/webm"
                           class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700"
                           @required(! $lesson)>
                    <p class="mt-1 text-xs text-gray-500">Format MP4 atau WebM, maksimal 200 MB.</p>
                </div>

                <div id="progress-wrap" class="hidden">
                    <div class="mb-1 flex justify-between text-xs text-gray-600">
                        <span id="progress-label">Mengunggah...</span>
                        <span id="progress-pct">0%</span>
                    </div>
                    <div class="h-2 rounded bg-gray-200">
                        <div id="progress-bar" class="h-2 rounded bg-indigo-700" style="width:0%"></div>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.courses.lessons.index', $course) }}"
                       class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                    <x-primary-button id="submit-btn">Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('lesson-form');
        const errorsBox = document.getElementById('form-errors');
        const wrap = document.getElementById('progress-wrap');
        const bar = document.getElementById('progress-bar');
        const pct = document.getElementById('progress-pct');
        const label = document.getElementById('progress-label');
        const btn = document.getElementById('submit-btn');

        function showErrors(messages) {
            errorsBox.innerHTML = messages.map(m => `<p>${m}</p>`).join('');
            errorsBox.classList.remove('hidden');
        }

        function resetUi() {
            btn.disabled = false;
            wrap.classList.add('hidden');
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            errorsBox.classList.add('hidden');
            btn.disabled = true;

            const hasFile = document.getElementById('video').files.length > 0;
            if (hasFile) {
                wrap.classList.remove('hidden');
                bar.style.width = '0%';
                pct.textContent = '0%';
                label.textContent = 'Mengunggah...';
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', form.action);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.upload.onprogress = (ev) => {
                if (!ev.lengthComputable) return;
                const p = Math.round((ev.loaded / ev.total) * 100);
                bar.style.width = p + '%';
                pct.textContent = p + '%';
                if (p === 100) label.textContent = 'Memproses di server...';
            };

            xhr.onload = () => {
                let res = {};
                try { res = JSON.parse(xhr.responseText); } catch (_) {}

                if (xhr.status >= 200 && xhr.status < 300 && res.redirect) {
                    window.location.href = res.redirect;
                    return;
                }

                resetUi();
                if (xhr.status === 422 && res.errors) {
                    showErrors(Object.values(res.errors).flat());
                } else if (xhr.status === 413) {
                    showErrors(['Ukuran file melebihi batas server. Cek upload_max_filesize dan post_max_size di php.ini.']);
                } else {
                    showErrors(['Terjadi kesalahan saat menyimpan. Silakan coba lagi.']);
                }
            };

            xhr.onerror = () => {
                resetUi();
                showErrors(['Koneksi terputus saat mengunggah. Silakan coba lagi.']);
            };

            xhr.send(new FormData(form));
        });
    </script>
</x-app-layout>