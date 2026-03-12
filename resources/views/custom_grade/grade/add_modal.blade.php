<x-modal name="add-grade" maxWidth="lg" position="center">

    <div class="p-6 space-y-5">

        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Add Grade
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'add-grade' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('custom-grade.grade.store') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Grade Name</label>
                <input
                    type="text"
                    name="name"
                    required
                    value="{{ old('name') }}"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                           dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                    placeholder="Example: 1"
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'add-grade' }))"
                    class="px-4 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-500
                           dark:hover:bg-blue-600"
                >
                    Save
                </button>
            </div>

        </form>

    </div>

    <!-- Auto Open Modal on Validation Error -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if ($errors->any() && session('error_modal') === 'add-grade')
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'add-grade' }));
            @endif
        });
    </script>

</x-modal>
