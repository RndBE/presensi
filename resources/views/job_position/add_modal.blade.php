<x-modal name="add-job-position" maxWidth="lg" position="center">

    <div class="p-6 space-y-5">

        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Add Job Position
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'add-job-position' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300"
            >
                ✕
            </button>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('job_position.store') }}" class="space-y-4">
            @csrf

            <!-- Code -->
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Job Position Code</label>
                <input
                    type="text"
                    name="code"
                    required
                    value="{{ old('code') }}"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                           dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                    placeholder="JOB-001"
                >
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Job Position Name</label>
                <input
                    type="text"
                    name="name"
                    required
                    value="{{ old('name') }}"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                           dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                    placeholder="Supervisor"
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Parent -->
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Parent Job Position</label>
                <select
                    name="parent_id"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                           dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                >
                    <option value="">-- No Parent --</option>
                    @foreach(\App\Models\JobPosition::all() as $parent)
                        <option value="{{ $parent->id }}"
                            {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'add-job-position' }))"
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if ($errors->any() && session('error_modal') === 'add')
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'add-job-position' }));
            @endif
        });
    </script>

</x-modal>
