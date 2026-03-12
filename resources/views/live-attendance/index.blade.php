<x-app-layout :title="'Live Attendance'">
<div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">
            Live Attendance
        </h1>

        <a href="{{ route('live_attendance.create') }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm shadow
                  hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition">
            Create location setting
        </a>
    </div>

    <!-- Table Wrapper -->
    <div x-data="dataTable()" x-init="init()">
        <!-- Top Controls -->
        <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-4">

            <!-- Per Page -->
            <div class="flex items-center gap-3">
                <span class="text-gray-500 dark:text-gray-400">Show</span>

                <select @change="perPage=$event.target.value"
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

        <!-- =============================== -->
        <!-- TABLE VERSION (FULL REPLACEMENT) -->
        <!-- =============================== -->
        <div class="w-full overflow-x-auto">
            <div class="inline-block min-w-full align-middle border border-gray-200 dark:border-gray-700 rounded-xl">

                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                    <!-- HEADER -->
                    <thead class="bg-gray-50 dark:bg-gray-900/40">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase whitespace-nowrap">
                                Location Name
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase whitespace-nowrap">
                                GPS Locations
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase whitespace-nowrap">
                                Assigned To
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase whitespace-nowrap">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <template x-for="row in paginatedData" :key="row.id">
                            <tr class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">

                                <!-- Location Name -->
                                <td class="px-4 py-3 text-gray-900 dark:text-gray-100 whitespace-nowrap"
                                    x-text="row.location_name">
                                </td>

                                <!-- GPS Count -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <button @click="showLocationDetail(row)"
                                        class="text-blue-600 dark:text-blue-400">
                                        <span x-text="row.gps_count"></span> locations
                                    </button>
                                </td>

                                <!-- Employee Count -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <button @click="showEmployeeDetail(row)"
                                        class="text-purple-600 dark:text-purple-300">
                                        <span x-text="row.employee_count"></span> employees
                                    </button>
                                </td>

                                <!-- ACTION DROPDOWN -->
                                <td class="px-4 py-3 text-right whitespace-nowrap">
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
                                            class="absolute right-0 mt-2 w-40 origin-top-right bg-white rounded-lg shadow-lg ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700 z-50">

                                            <a :href="`{{ url('/live-attendance') }}/${row.id}/edit`"
                                                class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200
                                                    hover:bg-gray-100 dark:hover:bg-gray-700/50">
                                                Edit
                                            </a>

                                            <button
                                                @click="
                                                    selectedDeleteId = row.id;
                                                    selectedDeleteName = row.location_name;
                                                    open = false;
                                                    showDeleteModal = true;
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
                            dark:border-gray-700 disabled:opacity-50">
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
                            dark:border-gray-700 disabled:opacity-50">
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.4175 9.9986C17.4178 10.1909 17.3446 10.3832 17.198 10.53L12.2013 15.5301C11.9085 15.8231 11.4337 15.8233 11.1407 15.5305C10.8477 15.2377 10.8475 14.7629 11.1403 14.4699L14.8604 10.7472L3.33301 10.7472C2.91879 10.7472 2.58301 10.4114 2.58301 9.99715C2.58301 9.58294 2.91879 9.24715 3.33301 9.24715L14.8549 9.24715L11.1403 5.53016C10.8475 5.23717 10.8477 4.7623 11.1407 4.4695C11.4336 4.1767 11.9085 4.17685 12.2013 4.46984L17.1588 9.43049C17.3173 9.568 17.4175 9.77087 17.4175 9.99715C17.4175 9.99763 17.4175 9.99812 17.4175 9.9986Z" fill=""></path>
                            </svg>
                    </button>
                </div>
            </div>
        </div>

    <!-- ================================= -->
    <!-- MODAL DETAIL LOKASI -->
    <!-- ================================= -->
    @include('live-attendance.partials.location-detail-modal')

    <!-- ================================= -->
    <!-- MODAL DETAIL KARYAWAN -->
    <!-- ================================= -->
    @include('live-attendance.partials.employee-detail-modal')

    <!-- ================================= -->
    <!-- MODAL DELETE LOCATION SETTINGS -->
    <!-- ================================= -->
    @include('live-attendance.delete_modal')
    </div>
</div>

{{-- (SCRIPT) --}}
    <script>
        function dataTable() {
            return {
                showDeleteModal: false,
                selectedDeleteId: null,
                selectedDeleteName: "",

                openLocationDetail: false,
                openEmployeeDetail: false,
                selectedLocation: null,

                showLocationDetail(item) {
                    this.selectedLocation = item;
                    this.openLocationDetail = true;
                },

                showEmployeeDetail(item) {
                    this.selectedLocation = item;
                    this.openEmployeeDetail = true;
                },

                columns: [
                    { key: 'location_name', label: 'Location Setting Name', span: 'col-span-4' },
                    { key: 'gps_count', label: 'GPS Locations', span: 'col-span-4' },
                    { key: 'employee_count', label: 'Assigned To', span: 'col-span-4' },
                ],
                data: [],
                search: '',
                perPage: 10,
                currentPage: 1,

                init() {
                    this.fetchData();
                },

                async fetchData() {
                    try {
                        const res = await fetch("{{ route('live_attendance.data') }}");
                        this.data = await res.json();
                    } catch (err) {
                        console.error(err);
                    }
                },

                get filteredData() {
                    if(!this.search) return this.data;
                    return this.data.filter(item =>
                        Object.values(item).some(val => val && val.toString().toLowerCase().includes(this.search.toLowerCase()))
                    );
                },

                get totalEntries() { return this.filteredData.length; },
                get totalPages() { return Math.ceil(this.totalEntries / this.perPage); },
                get paginatedData() { const start=(this.currentPage-1)*this.perPage; return this.filteredData.slice(start, start+this.perPage); },
                get startEntry() { return this.totalEntries === 0 ? 0 : (this.currentPage-1)*this.perPage+1; },
                get endEntry() { return Math.min(this.currentPage*this.perPage, this.totalEntries); },

                prevPage() { if(this.currentPage>1) this.currentPage--; },
                nextPage() { if(this.currentPage<this.totalPages) this.currentPage++; },
                goToPage(page) { this.currentPage=page; },

                sortBy(key) {
                    this.data.sort((a,b)=> (a[key]>b[key]?1:-1));
                },

                get pagesAroundCurrent() {
                    let pages=[];
                    let start=Math.max(1,this.currentPage-2);
                    let end=Math.min(this.totalPages,this.currentPage+2);
                    for(let i=start;i<=end;i++) pages.push(i);
                    return pages;
                }
            }
        }
    </script>
</x-app-layout>
