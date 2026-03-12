<div class="border-gray-100 dark:border-gray-800">

    <div x-data="shiftTable()" x-init="init()" class="mt-6">
        <!-- Top Controls -->
        <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-4">

            <!-- Per Page -->
            <div class="flex items-center gap-3">
                <span class="text-gray-500 dark:text-gray-400">Show</span>

                <select x-model="perPage"
            class="h-9 rounded-lg border border-gray-300 bg-transparent py-1.5 pl-3 pr-8 text-sm
                    text-gray-800 dark:bg-gray-900 dark:text-white/90">
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="25">25</option>
                </select>

                <span class="text-gray-500 dark:text-gray-400">entries</span>
            </div>

            <!-- Search -->
            <div class="relative w-full max-w-xs">
                <svg class="absolute top-1/2 left-3 -translate-y-1/2 w-5 h-5 text-gray-400 dark:text-gray-500"
                        fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                            d="M9 3a6 6 0 100 12A6 6 0 009 3zM1 9a8 8 0 1114.32 4.906l3.387 3.387a1 1 0 01-1.414 1.414l-3.387-3.387A8 8 0 011 9z"
                            clip-rule="evenodd"/>
                </svg>
                <input type="text" x-model="search" placeholder="Search..."
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-10 pr-4 text-sm
                                text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            </div>

        </div>
        <!-- Table Wrapper -->
        <div class="w-full overflow-x-auto">
            <div class="inline-block min-w-full align-middle border border-gray-200 dark:border-gray-700 rounded-xl">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <!-- HEADER -->
                    <thead class="bg-gray-50 dark:bg-gray-900/40 ">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300">Code</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300">Schedule</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300">Label</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300">Color</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300"></th>
                        </tr>
                    </thead>
                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <template x-for="shift in paginated" :key="shift.id">
                            <tr class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">

                                <td class="px-4 py-3 font-medium text-gray-600 dark:text-gray-300" x-text="shift.name"></td>

                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300" x-text="shift.code"></td>

                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                                    <span x-text="shift.schedule_in"></span> -
                                    <span x-text="shift.schedule_out"></span>
                                </td>

                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                    <span class="text-gray-700 dark:text-gray-300" x-text="shift.label ?? '-' "></span>
                                </td>

                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                    <div class="h-5 w-5 rounded-full border" :style="'background:'+shift.color"></div>
                                </td>

                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                    <span
                                        class="px-2 py-1 rounded-full text-xs"
                                        :class="shift.status === 'active'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-300 text-red-700'"
                                        x-text="shift.status">
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-right text-gray-600 dark:text-gray-300">
                                    <div class="relative inline-block text-left" x-data="{ open:false }">

                                        <button @click="open = !open"
                                            class="inline-flex items-center gap-1 rounded-md bg-white px-3 py-1.5 text-sm font-medium
                                    text-gray-700 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50 transition
                                    dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-700 dark:hover:bg-gray-700/50">
                                            Action
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                class="h-4 w-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </button>

                                        <div x-show="open" x-transition @click.away="open=false"
                                            class="absolute right-0 mt-2 w-40 origin-top-right bg-white dark:bg-gray-800
                                                rounded-lg shadow-lg ring-1 ring-gray-200 dark:ring-gray-700 z-50">
                                            <a :href="`/attendance/shift/${shift.id}/edit`"
                                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700
                                                    hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700/60">
                                                Edit
                                            </a>

                                            <form :action="`/attendance/shift/${shift.id}/toggle-status`" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="w-full flex items-center gap-2 px-4 py-2 text-sm
                                                        text-gray-700 hover:bg-gray-100
                                                        dark:text-gray-200 dark:hover:bg-gray-700/60">

                                                    <span x-text="shift.status === 'active' ? 'Set inactive' : 'Set active'"></span>
                                                </button>
                                            </form>

                                            <button
                                                @click="
                                                    selectedId = shift.id;
                                                    selectedName = shift.name;
                                                    showDelete = true;
                                                    open = false;
                                                "
                                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700
                                                    hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700/60">
                                                Permanently Delete
                                            </button>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        </template>

                    </tbody>

                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="border-t border-gray-100 py-4 pr-4 pl-[18px] dark:border-gray-800">
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between">
                <p class="border-b border-gray-100 pb-3 text-center text-sm font-medium text-gray-500 xl:border-b-0 xl:pb-0 xl:text-left dark:border-gray-800 dark:text-gray-400">
                    Showing <span x-text="startEntry">1</span> to <span x-text="endEntry">10</span> of <span x-text="totalEntries">30</span> entries
                </p>

                <div class="flex items-center justify-center gap-0.5 pt-4 xl:justify-end xl:pt-0">
                    <!-- Prev -->
                    <button @click="prevPage()" :disabled="currentPage===1"
                        class="h-9 w-9 flex items-center justify-center rounded-md border bg-white dark:bg-gray-800
                            dark:border-gray-700 disabled:opacity-50 text-gray-600 dark:text-gray-300">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.58301 9.99868C2.58272 10.1909 2.65588 10.3833 2.80249 10.53L7.79915 15.5301C8.09194 15.8231 8.56682 15.8233 8.85981 15.5305C9.15281 15.2377 9.15297 14.7629 8.86018 14.4699L5.14009 10.7472L16.6675 10.7472C17.0817 10.7472 17.4175 10.4114 17.4175 9.99715C17.4175 9.58294 17.0817 9.24715 16.6675 9.24715L5.14554 9.24715L8.86017 5.53016C9.15297 5.23717 9.15282 4.7623 8.85983 4.4695C8.56684 4.1767 8.09197 4.17685 7.79917 4.46984L2.84167 9.43049C2.68321 9.568 2.58301 9.77087 2.58301 9.99715C2.58301 9.99766 2.58301 9.99817 2.58301 9.99868Z" fill=""></path>
                            </svg>
                    </button>

                    <!-- Page Numbers -->
                    <template x-for="page in pagesAroundCurrent">
                        <button @click="goToPage(page)"
                            :class="currentPage===page
                                    ? 'bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300'
                                    : ''"
                            class="h-9 w-9 flex items-center justify-center rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
                            <span x-text="page"></span>
                        </button>
                    </template>

                    <!-- Next -->
                    <button @click="nextPage()" :disabled="currentPage===totalPages"
                        class="h-9 w-9 flex items-center justify-center rounded-md border bg-white dark:bg-gray-800
                            dark:border-gray-700 disabled:opacity-50 text-gray-600 dark:text-gray-300">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.4175 9.9986C17.4178 10.1909 17.3446 10.3832 17.198 10.53L12.2013 15.5301C11.9085 15.8231 11.4337 15.8233 11.1407 15.5305C10.8477 15.2377 10.8475 14.7629 11.1403 14.4699L14.8604 10.7472L3.33301 10.7472C2.91879 10.7472 2.58301 10.4114 2.58301 9.99715C2.58301 9.58294 2.91879 9.24715 3.33301 9.24715L14.8549 9.24715L11.1403 5.53016C10.8475 5.23717 10.8477 4.7623 11.1407 4.4695C11.4336 4.1767 11.9085 4.17685 12.2013 4.46984L17.1588 9.43049C17.3173 9.568 17.4175 9.77087 17.4175 9.99715C17.4175 9.99763 17.4175 9.99812 17.4175 9.9986Z" fill=""></path>
                            </svg>
                    </button>
                </div>
            </div>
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
</div>
<script>
function shiftTable() {
    return {
        rows: @json($shifts),

        search: "",
        currentPage: 1,
        perPage: 10,

        showDelete: false,
        selectedId: null,
        selectedName: "",

        init() {
            // Reset page saat search berubah
            this.$watch("search", () => {
                this.currentPage = 1
            });

            // Reset page saat perPage berubah
            this.$watch("perPage", () => {
                this.currentPage = 1
            });
        },

        // Filter Search
        get filtered() {
            let s = this.search.toLowerCase();

            return this.rows.filter(r =>
                r.name.toLowerCase().includes(s) ||
                r.code.toLowerCase().includes(s) ||
                (r.label ?? '').toLowerCase().includes(s)
            );
        },

        // Pagination Slice
        get paginated() {
            let start = (this.currentPage - 1) * this.perPage;
            return this.filtered.slice(start, start + Number(this.perPage));
        },

        // Total Pages
        get totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },

        // Page Navigation
        nextPage() {
            if (this.currentPage < this.totalPages) this.currentPage++;
        },

        prevPage() {
            if (this.currentPage > 1) this.currentPage--;
        },

        goToPage(page) {
            if (page >= 1 && page <= this.totalPages) {
                this.currentPage = page;
            }
        },

        // Dynamic page number around current
        get pagesAroundCurrent() {
            let pages = [];
            let start = Math.max(1, this.currentPage - 2);
            let end = Math.min(this.totalPages, this.currentPage + 2);

            for (let i = start; i <= end; i++) pages.push(i);
            return pages;
        },

        // Showing entries text
        get totalEntries() {
            return this.filtered.length;
        },

        get startEntry() {
            return this.totalEntries === 0 ? 0 : (this.currentPage - 1) * this.perPage + 1;
        },

        get endEntry() {
            let end = this.currentPage * this.perPage;
            return end > this.totalEntries ? this.totalEntries : end;
        }
    }
}
</script>

