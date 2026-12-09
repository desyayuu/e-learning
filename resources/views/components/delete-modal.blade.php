@props(['title' => 'Hapus data ini?'])

<div x-show="open" x-cloak style="display: none;" x-transition.opacity
     @keydown.escape.window="open = false"
     class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4"
     role="dialog" aria-modal="true">
    <div @click.outside="open = false" class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
        <h2 class="text-lg font-semibold text-gray-900">{{ $title }}</h2>
        <p class="mt-3 text-sm leading-6 text-gray-600">{{ $slot }}</p>

        <form method="POST" :action="action" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" @click="open = false"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </button>
            <button type="submit"
                    class="rounded-md bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
       Y           Delete
            </button>
        </form>
    </div>
</div>