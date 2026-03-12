{{-- EDIT GRADE MODAL --}}
<x-modal name="edit-grade-{{ $grade->id }}" maxWidth="lg" position="center">

    <div class="p-6 space-y-5">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Edit Grade
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-grade-{{ $grade->id }}' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('custom-grade.grade.update', $grade->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- NAME --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Grade Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $grade->name) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                              dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                />
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-grade-{{ $grade->id }}' }))"
                    class="px-4 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300">
                    Cancel
                </button>

                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                    Update
                </button>
            </div>
        </form>
    </div>

    {{-- AUTO OPEN WHEN ERROR (KHUSUS MODAL INI) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if ($errors->any() && session('error_modal') === 'edit-grade-' . $grade->id)
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-grade-{{ $grade->id }}' }));
            @endif
        });
    </script>

</x-modal>
