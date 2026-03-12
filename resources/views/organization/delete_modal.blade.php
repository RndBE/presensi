{{-- DELETE CONFIRMATION MODAL --}}
<x-modal name="delete-organization-{{ $organization->id }}" maxWidth="sm" position="center">
    <div class="p-6">

        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 text-center">
            Delete Organization
        </h2>

        <p class="text-gray-600 dark:text-gray-300 mb-6 text-center">
            Are you sure you want to delete
            <span class="font-semibold">{{ $organization->name }}</span>?
            This action cannot be undone.
        </p>

        <form method="POST" action="{{ route('organization.destroy', $organization->id) }}">
            @csrf
            @method('DELETE')

            <!-- WRAPPER FLEX FULL WIDTH (PENTING) -->
            <div class="w-full flex justify-center gap-4 mt-6">

                <!-- Cancel Button -->
                <button type="button"
                    @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'delete-organization-{{ $organization->id }}' }))"
                    class="px-5 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                           text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                    Cancel
                </button>

                <!-- Delete Button -->
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 dark:hover:bg-red-800">
                    Delete
                </button>

            </div>

        </form>

    </div>
</x-modal>
