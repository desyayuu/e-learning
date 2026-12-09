<x-app-layout>
    <div class="p-8">
        <h2 class="text-xl font-semibold text-gray-800">{{ $course ? 'Edit Course' : 'Add Course' }}</h2>
    </div>

    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <form method="POST"
                  action="{{ $course ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
                  class="space-y-5 rounded-xl border border-gray-200 bg-white p-6">
                @csrf
                @if ($course) @method('PUT') @endif

                <div>
                    <x-input-label for="title" value="Title" />
                    <x-text-input id="title" name="title" class="mt-1 block w-full"
                                  :value="old('title', $course?->title)" required />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="Description" />
                    <textarea id="description" name="description" rows="5"
                              class="mt-1 block w-full rounded-md border-blue-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $course?->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $course?->status ?? 'draft') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Only published courses are visible for students.</p>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.courses.index') }}"
                       class="rounded-xl border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
                    <x-primary-button>Save</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>