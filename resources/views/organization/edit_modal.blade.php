{{-- EDIT ORGANIZATION MODAL --}}
<x-modal name="edit-organization-{{ $organization->id }}" maxWidth="lg" position="center">

    <div class="p-6 space-y-5">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                Edit Organization
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-organization-{{ $organization->id }}' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                ✕
            </button>
        </div>

        <form method="POST" action="{{ route('organization.update', $organization->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- CODE --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Organization Code</label>
                <input type="text" name="code"
                       value="{{ old('code', $organization->code) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                              dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                />
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- NAME --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Organization Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $organization->name) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                              dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                />
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- PARENT --}}
            <div>
                <label class="block text-sm font-medium dark:text-gray-300 mb-1">Parent Organization</label>
                <select name="parent_id"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                           dark:bg-gray-800 dark:text-gray-200 px-3 py-2">

                    <option value="">-- No Parent --</option>

                    @foreach(\App\Models\Organization::all() as $parent)
                        <option value="{{ $parent->id }}"
                            {{ old('parent_id', $organization->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'edit-organization-{{ $organization->id }}' }))"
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
            @if ($errors->any() && session('error_modal') === 'edit-' . $organization->id)
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-organization-{{ $organization->id }}' }));
            @endif
        });
    </script>

</x-modal>
