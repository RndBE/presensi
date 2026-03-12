{{-- EDIT JOB LEVEL MODAL --}}
<x-modal name="edit-job-level-{{ $job_level->id }}" maxWidth="lg" position="center">

    <div class="p-6 space-y-5">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Edit Job Level
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-job-level-{{ $job_level->id }}' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                ✕
            </button>
        </div>

        <form method="POST" action="{{ route('job_level.update', $job_level->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- CODE --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Job Level Code</label>
                <input type="text" name="code"
                       value="{{ old('code', $job_level->code) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                              dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                />
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- NAME --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Job Level Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $job_level->name) }}"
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
                    @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-job-level-{{ $job_level->id }}' }))"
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
            @if ($errors->any() && session('error_modal') === 'edit-' . $job_level->id)
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-job-level-{{ $job_level->id }}' }));
            @endif
        });
    </script>

</x-modal>
