{{-- EDIT CLASS MODAL --}}
<x-modal name="edit-class-{{ $class->id }}" maxWidth="lg" position="center">

    <div class="p-6 space-y-5">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Edit Class
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-class-{{ $class->id }}' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                ✕
            </button>
        </div>

        <form method="POST" action="{{ route('custom-grade.class.update', $class->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- CLASS NAME --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Class Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $class->name) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                              dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- FROM --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">From</label>
                <input type="number" step="0.01" name="from"
                       value="{{ old('from', $class->from) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                              dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                @error('from')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- TO --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">To</label>
                <input type="number" step="0.01" name="to"
                       value="{{ old('to', $class->to) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                              dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                @error('to')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- GRADE SELECT --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Grade</label>
                <select name="grade_id"
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                               dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                    <option value="">-- Select Grade --</option>

                    @foreach ($grades as $g)
                        <option value="{{ $g->id }}" {{ old('grade_id', $class->grade_id) == $g->id ? 'selected' : '' }}>
                            {{ $g->name }}
                        </option>
                    @endforeach
                </select>
                @error('grade_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                        @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-class-{{ $class->id }}' }))"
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

    {{-- AUTO OPEN WHEN ERROR --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if ($errors->any() && session('error_modal') === 'edit-class-' . $class->id)
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-class-{{ $class->id }}' }));
            @endif
        });
    </script>

</x-modal>
