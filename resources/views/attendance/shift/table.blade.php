<div x-data="shiftTable()" x-init="init()" class="mt-6">

    <!-- Search + Create Button -->
    <div class="flex justify-between mb-4">
        <input
            type="text"
            placeholder="Search shift..."
            x-model="search"
            class="px-3 py-2 rounded-lg border dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200"
        >

        <a href="{{ route('attendance.shift.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
           + Create Shift
        </a>
    </div>

    <!-- Table Wrapper -->
    <div class="w-full overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

            <!-- HEADER -->
            <thead class="bg-gray-50 dark:bg-gray-900/40">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold">Code</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold">Schedule</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold">Label</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold">Color</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold">Action</th>
                </tr>
            </thead>

            <!-- BODY -->
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                <template x-for="shift in paginated" :key="shift.id">
                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">

                        <td class="px-4 py-3 font-medium" x-text="shift.name"></td>

                        <td class="px-4 py-3" x-text="shift.code"></td>

                        <td class="px-4 py-3 text-sm">
                            <span x-text="shift.schedule_in"></span> -
                            <span x-text="shift.schedule_out"></span>
                        </td>

                        <td class="px-4 py-3">
                            <span class="text-gray-700 dark:text-gray-300" x-text="shift.label ?? '-' "></span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="h-5 w-5 rounded-full border" :style="'background:'+shift.color"></div>
                        </td>

                        <td class="px-4 py-3">
                            <span
                                class="px-2 py-1 rounded-full text-xs"
                                :class="shift.status === 'active'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-gray-300 text-gray-700'"
                                x-text="shift.status">
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <div class="relative inline-block text-left" x-data="{ open:false }">

                                <button @click="open = !open"
                                    class="inline-flex items-center gap-1 rounded-md bg-white dark:bg-gray-800 px-3 py-1.5
                                           text-sm font-medium border dark:border-gray-700">
                                    Action
                                </button>

                                <div x-show="open" x-transition @click.away="open=false"
                                    class="absolute right-0 mt-2 w-40 origin-top-right bg-white dark:bg-gray-800
                                           rounded-lg shadow-lg ring-1 ring-gray-200 dark:ring-gray-700 z-50">

                                    <a :href="'/attendance/shift/'+shift.id+'/edit'"
                                        class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700/50">
                                        Edit
                                    </a>

                                    <button
                                        @click="
                                            selectedId = shift.id;
                                            selectedName = shift.name;
                                            showDelete = true;
                                            open = false;
                                        "
                                        class="block w-full text-left px-4 py-2 text-sm text-red-600
                                               hover:bg-gray-100 dark:hover:bg-gray-700/50">
                                        Delete
                                    </button>

                                </div>
                            </div>
                        </td>

                    </tr>
                </template>

            </tbody>

        </table>
    </div>

    <!-- PAGINATION -->
    <div class="flex justify-between items-center mt-4">
        <button @click="prevPage"
            class="px-3 py-1 border rounded disabled:opacity-50"
            :disabled="page===1">
            Prev
        </button>

        <span x-text="'Page '+page+' of '+totalPages"></span>

        <button @click="nextPage"
            class="px-3 py-1 border rounded disabled:opacity-50"
            :disabled="page===totalPages">
            Next
        </button>
    </div>


    <!-- DELETE MODAL -->
    <div x-show="showDelete"
         class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
         x-transition>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-xl w-full max-w-md"
             @click.away="showDelete = false">

            <h2 class="text-lg font-semibold">Delete Shift</h2>

            <p class="mt-2 text-sm">
                Are you sure you want to delete
                <span class="font-semibold text-red-600" x-text="selectedName"></span>?
                This action cannot be undone.
            </p>

            <div class="mt-6 flex justify-end gap-3">

                <button @click="showDelete = false"
                        class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>

                <form :action="'/attendance/shift/'+selectedId" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
