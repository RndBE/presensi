<div
    x-show="showDeleteModal"
    x-transition
    class="fixed inset-0 flex items-center justify-center bg-black/40 z-50"
>
    <div @click.away="showDeleteModal = false"
         class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-md p-6">

        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
            Delete Location
        </h2>

        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
            Are you sure you want to permanently delete
            <span class="font-semibold text-red-600" x-text="selectedDeleteName"></span>?
            <br>This action cannot be undone.
        </p>

        <div class="mt-6 flex justify-end space-x-3">

            <!-- Cancel -->
            <button @click="showDeleteModal = false"
                    class="px-4 py-2 rounded-lg border border-gray-400 text-gray-700
                           dark:text-gray-200 dark:border-gray-600">
                Cancel
            </button>

            <!-- Confirm Delete -->
            <form :action="`/live-attendance/${selectedDeleteId}`" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
