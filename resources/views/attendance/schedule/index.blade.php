
<div class="border-gray-100 dark:border-gray-800">
    <div x-data="{ activeTab: 'active' }">

        <!-- TAB NAV -->
        <div class="rounded-t-xl border border-gray-200 p-3 dark:border-gray-800">
            <nav class="inline-flex gap-2 rounded-lg bg-gray-100 p-1 dark:bg-gray-900">
                <button
                    class="inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200 ease-in-out"
                    :class="activeTab === 'active' ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-white/[0.03] dark:text-white' : 'bg-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                    @click="activeTab = 'active'"
                >
                    Active
                </button>
                <button
                    class="inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200 ease-in-out"
                    :class="activeTab === 'inactive' ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-white/[0.03] dark:text-white' : 'bg-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                    @click="activeTab = 'inactive'"
                >
                    Inactive
                </button>
            </nav>
        </div>

        <!-- TAB CONTENT -->
        <div class="border-t border-gray-100 p-5 sm:p-6 dark:border-gray-800">
            <div x-data="scheduleTable()" class="overflow-hidden rounded-xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">

                <!-- Top Controls -->
                <div class="mb-4 flex flex-col gap-2 px-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="text-gray-500 dark:text-gray-400"> Show </span>

                        <select x-model="perPage"
                            class="h-9 rounded-lg border border-gray-300 bg-transparent py-1.5 px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="10">10</option>
                            <option value="8">8</option>
                            <option value="5">5</option>
                        </select>

                        <span class="text-gray-500 dark:text-gray-400"> entries </span>
                    </div>

                    <!-- Search -->
                    <div class="relative">
                        <input type="text" x-model="search" placeholder="Search..."
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-11 pr-4 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white xl:w-[300px]">

                        <div class="absolute top-1/2 left-4 -translate-y-1/2 text-gray-500">
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.04199 9.37363C3.04199 5.87693 5.87735 3.04199 9.37533 3.04199C12.8733 3.04199 15.7087 5.87693 15.7087 9.37363C15.7087 12.8703 12.8733 15.7053 9.37533 15.7053C5.87735 15.7053 3.04199 12.8703 3.04199 9.37363ZM9.37533 1.54199C5.04926 1.54199 1.54199 5.04817 1.54199 9.37363C1.54199 13.6991 5.04926 17.2053 9.37533 17.2053C11.2676 17.2053 13.0032 16.5344 14.3572 15.4176L17.1773 18.238C17.4702 18.5309 17.945 18.5309 18.2379 18.238C18.5308 17.9451 18.5309 17.4703 18.238 17.1773L15.4182 14.3573C16.5367 13.0033 17.2087 11.2669 17.2087 9.37363C17.2087 5.04817 13.7014 1.54199 9.37533 1.54199Z" fill=""></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Table Header -->
                <div class="max-w-full overflow-x-auto">
                    <div class="min-w-[900px]">
                        <div class="grid grid-cols-12 border-t border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900/40">

                            <div class="col-span-3 px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">
                                Schedule name
                            </div>
                            <div class="col-span-2 px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">
                                Effective date
                            </div>
                            <div class="col-span-2 px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">
                                Shift pattern
                            </div>
                            <div class="col-span-2 px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">
                                Assigned to
                            </div>
                            <div class="col-span-2 px-4 py-3 font-semibold text-gray-600 dark:text-gray-300">
                                Description
                            </div>
                            <div class="col-span-1 px-4 py-3"></div>
                        </div>

                        <!-- Table Body -->
                        <template x-for="item in paginatedData" :key="item.id">
                            <div class="grid grid-cols-12 border-t border-gray-100 dark:border-gray-800">
                                <div class="col-span-3 px-4 py-3 text-sm text-gray-800 dark:text-gray-200" x-text="item.name"></div>
                                <div class="col-span-2 px-4 py-3 text-sm text-gray-800 dark:text-gray-200" x-text="item.effective_date"></div>
                                <div class="col-span-2 px-4 py-3 text-sm text-gray-800 dark:text-gray-200" x-text="item.shift_pattern"></div>
                                <div class="col-span-2 px-4 py-3 text-sm text-gray-800 dark:text-gray-200" x-text="item.assigned_to"></div>
                                <div class="col-span-2 px-4 py-3 text-sm text-gray-800 dark:text-gray-200 truncate" x-text="item.description"></div>

                                <!-- Action -->
                                <div class="col-span-1 px-4 py-3 text-right">
                                    <button class="text-blue-500 hover:underline text-sm">Edit</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="flex items-center justify-between p-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Showing <span x-text="from"></span> to <span x-text="to"></span> of
                        <span x-text="filtered.length"></span> entries
                    </p>

                    <div class="flex gap-2">

                        <button @click="prevPage" :disabled="page===1" class="mr-2.5 flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-gray-700 shadow-theme-xs hover:bg-gray-50 disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]">
                            Previous
                        </button>

                        <button @click="goToPage(1)" :class="currentPage === 1 ? 'bg-blue-500/[0.08] text-brand-500' : 'text-gray-700 dark:text-gray-400'" class="flex h-10 w-10 items-center justify-center rounded-lg text-sm font-medium hover:bg-blue-500/[0.08] hover:text-brand-500 dark:hover:text-brand-500" >
                            1
                        </button>

                        <button @click="nextPage()" class="ml-2.5 flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-gray-700 shadow-theme-xs hover:bg-gray-50 disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03]" :disabled="to >= filtered.length">
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script>
        function scheduleTable() {
            return {
                search: "",
                perPage: 10,
                page: 1,

                data: [
                    { id: 1, name: "Morning Shift", effective_date: "2025-01-01", shift_pattern: "08:00 - 17:00", assigned_to: "Staff A", description: "Reguler shift" },
                    { id: 2, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 3, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 4, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 5, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 6, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 7, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 8, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 9, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 10, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                    { id: 11, name: "Night Shift", effective_date: "2025-01-01", shift_pattern: "21:00 - 06:00", assigned_to: "Staff B", description: "Shift malam" },
                ],

                get filtered() {
                    if (!this.search) return this.data;
                    return this.data.filter(i =>
                        Object.values(i).some(val =>
                            String(val).toLowerCase().includes(this.search.toLowerCase())
                        )
                    );
                },

                get paginatedData() {
                    const start = (this.page - 1) * this.perPage;
                    return this.filtered.slice(start, start + this.perPage);
                },

                get from() {
                    return (this.page - 1) * this.perPage + 1;
                },

                get to() {
                    return Math.min(this.page * this.perPage, this.filtered.length);
                },

                nextPage() {
                    if (this.to < this.filtered.length) this.page++;
                },

                prevPage() {
                    if (this.page > 1) this.page--;
                }
            }
        }
    </script>
</div>
