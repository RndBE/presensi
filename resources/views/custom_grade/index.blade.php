<x-app-layout :title="'Custom Grade'">

<div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
    <div class="rounded-xl border border-gray-200 p-6 dark:border-gray-800"
         x-data="{ activeTab: '{{ request('tab', 'grade') }}' }">
        <div class="flex flex-col gap-6 sm:flex-row sm:gap-8">

            <!-- Sidebar Tabs -->
            <div class="overflow-x-auto pb-2 sm:w-[200px]">
                <nav class="flex w-full flex-row sm:flex-col sm:space-y-2">
                    <button
                        class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-200 ease-in-out sm:p-3"
                        :class="activeTab === 'grade' ? 'text-brand-500 dark:bg-brand-400/20 dark:text-brand-400 bg-brand-50' : 'bg-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                        @click="window.location.href = '{{ route('custom-grade.index') }}?tab=grade'">
                        Grade
                    </button>
                    <button
                        class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-200 ease-in-out sm:p-3"
                        :class="activeTab === 'class' ? 'text-brand-500 dark:bg-brand-400/20 dark:text-brand-400 bg-brand-50' : 'bg-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                        @click="window.location.href = '{{ route('custom-grade.index') }}?tab=class'">
                        Class
                    </button>
                </nav>
            </div>

            <!-- Tab Contents -->
            <div class="flex-1">
                <!-- ================== GRADE TAB ================== -->
                <div x-show="activeTab === 'grade'" x-cloak>
                    @include('custom_grade.grade.index')
                </div>

                <!-- ================== CLASS TAB ================== -->
                <div x-show="activeTab === 'class'" x-cloak>
                    @include('custom_grade.class.index')
                </div>
            </div>
        </div>
    </div>
</div>

</x-app-layout>
