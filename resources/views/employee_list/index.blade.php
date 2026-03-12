<x-app-layout :title="'Employee list'">
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">
                Employee list
            </h1>

            <!-- Add Employee list (Dropdown) -->
            <div class="relative">
                <a href="{{ route('employee_list.create') }}"
                class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm shadow
                        hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition">
                    Add Employee list
                </a>
            </div>
        </div>

        <!-- Controls -->
        <div x-data="dataTable()" x-init="init()" class="overflow-hidden rounded-xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">

            <!-- Top Controls -->
            <div class="mb-4 flex flex-col gap-2 px-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="text-gray-500 dark:text-gray-400">Show</span>
                    <div x-data="{ isOptionSelected: false }" class="relative z-20">
                        <select @click="isOptionSelected=true" @change="perPage=$event.target.value" class="dark:bg-dark-900 h-9 w-full rounded-lg border border-gray-300 bg-transparent py-2 pr-8 pl-3 text-sm text-gray-800 dark:text-white/90 dark:placeholder:text-white/30">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                        </select>
                        <span class="absolute top-1/2 right-2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M3.8335 5.9165L8 10.0832L12.1668 5.9165" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <span class="text-gray-500 dark:text-gray-400">entries</span>
                </div>

                <div class="relative w-full max-w-xs">
                    <!-- Icon -->
                    <svg class="absolute top-1/2 left-3 -translate-y-1/2 w-5 h-5 text-gray-400 dark:text-gray-500 pointer-events-none"
                        viewBox="0 0 20 20" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.04199 9.37363C3.04199 5.87693 5.87735 3.04199 9.37533 3.04199C12.8733 3.04199 15.7087 5.87693 15.7087 9.37363C15.7087 12.8703 12.8733 15.7053 9.37533 15.7053C5.87735 15.7053 3.04199 12.8703 3.04199 9.37363ZM9.37533 1.54199C5.04926 1.54199 1.54199 5.04817 1.54199 9.37363C1.54199 13.6991 5.04926 17.2053 9.37533 17.2053C11.2676 17.2053 13.0032 16.5344 14.3572 15.4176L17.1773 18.238C17.4702 18.5309 17.945 18.5309 18.2379 18.238C18.5308 17.9451 18.5309 17.4703 18.238 17.1773L15.4182 14.3573C16.5367 13.0033 17.2087 11.2669 17.2087 9.37363C17.2087 5.04817 13.7014 1.54199 9.37533 1.54199Z"/>
                    </svg>

                    <!-- Input -->
                    <input type="text" x-model="search" placeholder="Search..."
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-10 pr-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                </div>

            </div>

            <!-- Table -->
            <div class="max-w-full overflow-x-auto">
                <div class="min-w-[1102px]">

                    <!-- Header -->
                    <div class="grid grid-cols-12 border-t border-gray-200 dark:border-gray-800">
                        <template x-for="column in columns" :key="column.key">
                            <div :class="column.span + ' flex items-center border-r border-gray-200 px-4 py-3 dark:border-gray-800 cursor-pointer'" @click="sortBy(column.key)">
                                <div class="flex w-full items-center justify-between">
                                    <p class="text-theme-sm font-medium text-gray-700 dark:text-gray-400" x-text="column.label"></p>
                                    <span class="flex flex-col gap-0.5">
                                        <svg class="fill-gray-300 dark:fill-gray-700" width="8" height="5"><path d="M4.40962 0.585167C4.21057 0.300808 3.78943 0.300807 3.59038 0.585166L1.05071 4.21327C0.81874 4.54466 1.05582 5 1.46033 5H6.53967C6.94418 5 7.18126 4.54466 6.94929 4.21327L4.40962 0.585167Z"/></svg>
                                        <svg class="fill-gray-300 dark:fill-gray-700" width="8" height="5"><path d="M4.40962 4.41483C4.21057 4.69919 3.78943 4.69919 3.59038 4.41483L1.05071 0.786732C0.81874 0.455343 1.05582 0 1.46033 0H6.53967C6.94418 0 7.18126 0.455342 6.94929 0.786731L4.40962 4.41483Z"/></svg>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Body -->
                    <template x-for="person in paginatedData" :key="person.id">
                        <div class="grid grid-cols-12 border-t border-gray-100 dark:border-gray-800">
                            <div class="col-span-3 flex items-center border-r border-gray-100 px-4 py-3 dark:border-gray-800">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-700 text-sm font-semibold"
                                        x-show="!person.image">
                                        <span x-text="person.name.split(' ').map(n => n[0]).join('').substring(0,3).toUpperCase()"></span>
                                    </div>

                                    <div class="h-10 w-10 overflow-hidden rounded-full" x-show="person.image">
                                        <img :src="person.image" alt="user" class="object-cover w-full h-full">
                                    </div>

                                    <div>
                                        <span class="text-theme-sm block font-medium text-gray-800 dark:text-white/90" x-text="person.name"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-2 flex items-center border-r border-gray-100 px-4 py-3 dark:border-gray-800">
                                <p class="text-theme-sm text-gray-700 dark:text-gray-400" x-text="person.employee_id"></p>
                            </div>
                            <div class="col-span-2 flex items-center border-r border-gray-100 px-4 py-3 dark:border-gray-800">
                                <p class="text-theme-sm text-gray-700 dark:text-gray-400" x-text="person.organization"></p>
                            </div>
                            <div class="col-span-2 flex items-center border-r border-gray-100 px-4 py-3 dark:border-gray-800">
                                <p class="text-theme-sm text-gray-700 dark:text-gray-400" x-text="person.job_position"></p>
                            </div>
                            <div class="col-span-2 flex items-center border-r border-gray-100 px-4 py-3 dark:border-gray-800">
                                <p class="text-theme-sm text-gray-700 dark:text-gray-400" x-text="person.email"></p>
                            </div>
                            <div class="col-span-1 flex items-center border-r border-gray-100 px-4 py-3 dark:border-gray-800">
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <!-- Action Button -->
                                    <button
                                        @click="open = !open"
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
                                    <!-- Dropdown -->
                                    <div x-show="open" x-transition @click.away="open = false" class="absolute right-0 mt-2 w-40 origin-top-right bg-white rounded-lg shadow-lg ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700 z-50" >
                                        <!-- Trigger Edit Modal -->
                                        <a x-bind:href="`/detail-employee/personal/${person.id}`"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100
                                                dark:text-gray-200 dark:hover:bg-gray-700/60">
                                            Detail
                                        </a>

                                        <!-- Trigger Delete Modal -->
                                        <button @click="
                                                open = false;
                                                window.dispatchEvent(new CustomEvent('open-modal', {
                                                    detail: 'delete-karyawans-'
                                                }));" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700
                                                hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700/60">
                                            Permanently delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Pagination -->
            <div class="border-t border-gray-100 py-4 pr-4 pl-[18px] dark:border-gray-800">
                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between">
                    <p class="border-b border-gray-100 pb-3 text-center text-sm font-medium text-gray-500 xl:border-b-0 xl:pb-0 xl:text-left dark:border-gray-800 dark:text-gray-400">
                        Showing <span x-text="startEntry">1</span> to <span x-text="endEntry">10</span> of <span x-text="totalEntries">30</span> entries
                    </p>

                    <div class="flex items-center justify-center gap-0.5 pt-4 xl:justify-end xl:pt-0">
                        <button @click="prevPage()" :disabled="currentPage === 1" class="flex h-10 w-10 items-center justify-center rounded-lg border bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M2.58301 9.99868C2.58272 10.1909 2.65588 10.3833 2.80249 10.53L7.79915 15.5301C8.09194 15.8231 8.56682 15.8233 8.85981 15.5305C9.15281 15.2377 9.15297 14.7629 8.86018 14.4699L5.14009 10.7472L16.6675 10.7472C17.0817 10.7472 17.4175 10.4114 17.4175 9.99715C17.4175 9.58294 17.0817 9.24715 16.6675 9.24715L5.14554 9.24715L8.86017 5.53016C9.15297 5.23717 9.15282 4.7623 8.85983 4.4695C8.56684 4.1767 8.09197 4.17685 7.79917 4.46984L2.84167 9.43049C2.68321 9.568 2.58301 9.77087 2.58301 9.99715C2.58301 9.99766 2.58301 9.99817 2.58301 9.99868Z" fill=""></path>
                            </svg>
                        </button>

                        <template x-for="page in pagesAroundCurrent" :key="page">
                            <button @click="goToPage(page)" :class="currentPage === page ? 'bg-blue-500/[0.08] text-brand-500' : 'text-gray-700 dark:text-gray-400'" class="flex h-10 w-10 items-center justify-center rounded-lg text-sm font-medium hover:bg-blue-500/[0.08]">
                                <span x-text="page"></span>
                            </button>
                        </template>

                        <button @click="nextPage()" :disabled="currentPage === totalPages" class="flex h-10 w-10 items-center justify-center rounded-lg border bg-white text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.4175 9.9986C17.4178 10.1909 17.3446 10.3832 17.198 10.53L12.2013 15.5301C11.9085 15.8231 11.4337 15.8233 11.1407 15.5305C10.8477 15.2377 10.8475 14.7629 11.1403 14.4699L14.8604 10.7472L3.33301 10.7472C2.91879 10.7472 2.58301 10.4114 2.58301 9.99715C2.58301 9.58294 2.91879 9.24715 3.33301 9.24715L14.8549 9.24715L11.1403 5.53016C10.8475 5.23717 10.8477 4.7623 11.1407 4.4695C11.4336 4.1767 11.9085 4.17685 12.2013 4.46984L17.1588 9.43049C17.3173 9.568 17.4175 9.77087 17.4175 9.99715C17.4175 9.99763 17.4175 9.99812 17.4175 9.9986Z" fill=""></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function dataTable() {
                return {
                    columns: [
                        { key: 'name', label: 'Employee Name', span: 'col-span-3' },
                        { key: 'employee_id', label: 'Employee ID', span: 'col-span-2' },
                        { key: 'organization', label: 'Organization', span: 'col-span-2' },
                        { key: 'job_position', label: 'Job Position', span: 'col-span-2' },
                        { key: 'email', label: 'Email', span: 'col-span-2' },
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
                            const res = await fetch("{{ route('employee_list.data') }}");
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
    </div>
</x-app-layout>
