@props([
    'paginator',
    'pageName' => 'page', // default
])

<div
    x-data="{
        currentPage: {{ $paginator->currentPage() }},
        totalPages: {{ $paginator->lastPage() }},
        perPage: {{ $paginator->perPage() }},
        totalEntries: {{ $paginator->total() }},
        startEntry: {{ $paginator->firstItem() ?? 0 }},
        endEntry: {{ $paginator->lastItem() ?? 0 }},

        goToPage(page) {
            if (page >= 1 && page <= this.totalPages) {
                const params = new URLSearchParams(window.location.search);

                // Pastikan semua pagination tidak tertukar antar tab
                params.set('{{ $pageName }}', page);

                // Hapus param page lain agar tidak mengganggu tab lain
                const allPages = ['page','grade_page','class_page'];
                allPages.forEach(p => {
                    if (p !== '{{ $pageName }}') params.delete(p);
                });

                window.location.search = params.toString();
            }
        },

        prevPage() { this.goToPage(this.currentPage - 1); },
        nextPage() { this.goToPage(this.currentPage + 1); },

        get pagesAroundCurrent() {
            const range = [];
            for (let i = this.currentPage - 1; i <= this.currentPage + 1; i++) {
                if (i > 1 && i < this.totalPages) range.push(i);
            }
            return range;
        }
    }"

    class="p-4 flex flex-col xl:flex-row xl:items-center xl:justify-between"
>

    <!-- Showing x to y -->
    <p class="border-b border-gray-100 pb-3 text-center text-sm font-medium text-gray-500
            xl:border-b-0 xl:pb-0 xl:text-left dark:border-gray-800 dark:text-gray-400">

        Showing <span x-text="startEntry"></span> to
        <span x-text="endEntry"></span> of
        <span x-text="totalEntries"></span> entries
    </p>

    <!-- Pagination Buttons -->
    <div class="flex items-center justify-center gap-0.5 pt-3 xl:justify-end xl:pt-0">

        <!-- Prev -->
        <button
            @click="prevPage()"
            :disabled="currentPage === 1"
            class="shadow-theme-xs mr-2.5 flex items-center justify-center rounded-lg border
                border-gray-300 bg-white px-3.5 py-2.5 text-gray-700 hover:bg-gray-50
                disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400
                dark:hover:bg-white/[0.03]"
        >
            Previous
        </button>

        <!-- Page 1 -->
        <button
            @click="goToPage(1)"
            :class="currentPage === 1
                ? 'bg-blue-500/[0.08] text-brand-500'
                : 'text-gray-700 dark:text-gray-400'"
            class="flex h-10 w-10 items-center justify-center rounded-lg text-sm font-medium
                hover:bg-blue-500/[0.08] hover:text-brand-500 dark:hover:text-brand-500"
        >
            1
        </button>

        <!-- ... before current -->
        <template x-if="currentPage > 3">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg">...</span>
        </template>

        <!-- Pages around current -->
        <template x-for="page in pagesAroundCurrent" :key="page">
            <button
                @click="goToPage(page)"
                :class="currentPage === page
                    ? 'bg-blue-500/[0.08] text-brand-500'
                    : 'text-gray-700 dark:text-gray-400'"
                class="flex h-10 w-10 items-center justify-center rounded-lg text-sm font-medium
                    hover:bg-blue-500/[0.08] hover:text-brand-500 dark:hover:text-brand-500"
            >
                <span x-text="page"></span>
            </button>
        </template>

        <!-- ... after current -->
        <template x-if="currentPage < totalPages - 2">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg">...</span>
        </template>

        <!-- Last Page -->
        <template x-if="totalPages > 1">
            <button
                @click="goToPage(totalPages)"
                :class="currentPage === totalPages
                    ? 'bg-blue-500/[0.08] text-brand-500'
                    : 'text-gray-700 dark:text-gray-400'"
                class="flex h-10 w-10 items-center justify-center rounded-lg text-sm font-medium
                    hover:bg-blue-500/[0.08]"
            >
                <span x-text="totalPages"></span>
            </button>
        </template>

        <!-- Next -->
        <button
            @click="nextPage()"
            :disabled="currentPage === totalPages"
            class="shadow-theme-xs ml-2.5 flex items-center justify-center rounded-lg border
                border-gray-300 bg-white px-3.5 py-2.5 text-gray-700 hover:bg-gray-50
                disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400
                dark:hover:bg-white/[0.03]"
        >
            Next
        </button>
    </div>
</div>
