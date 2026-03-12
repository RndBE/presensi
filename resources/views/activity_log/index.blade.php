<x-app-layout :title="'Activity Log'">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Activity Log
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                Activity Log
            </h3>
        </div>

        <!-- Controls -->
        <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-4">

            <!-- Show Entries -->
            <form method="GET" class="flex items-center gap-3">
                <span class="text-gray-500 dark:text-gray-400">Show</span>

                <div class="relative z-20">
                    <select name="limit"
                        onchange="this.form.submit()"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                        dark:focus:border-brand-800 h-9 appearance-none rounded-lg border border-gray-300
                        bg-transparent pr-8 pl-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900
                        dark:text-white/90">

                        @foreach ([5,10,25,50,100] as $item)
                            <option value="{{ $item }}" {{ $limit == $item ? 'selected' : '' }}
                                class="dark:bg-gray-900 dark:text-gray-400">
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Chevron Icon -->
                    <span class="absolute top-1/2 right-2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.2">
                            <path d="M3.8 5.9L8 10.1l4.2-4.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>

                <span class="text-gray-500 dark:text-gray-400">entries</span>

                <input type="hidden" name="search" value="{{ $search }}">
            </form>

            <!-- Search -->
            <x-search
                name="search"
                :value="$search"
                action="{{ route('activity_log.index') }}"
                placeholder="Search activity..."
            />

        </div>

        <!-- Table -->
        <div class="overflow-hidden border border-gray-200 dark:border-gray-700 rounded-xl">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/40">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                            Description
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                            Causer
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                            Properties
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                            Time
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($activities as $activity)
                        <tr class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">

                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                                {{ $activity->description }}
                            </td>

                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                {{ $activity->causer->name ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400 max-w-xs">
                                <pre class="whitespace-pre-wrap">
{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}
                                </pre>
                            </td>

                            <td class="px-4 py-3 text-right text-gray-700 dark:text-gray-300">
                                {{ $activity->created_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                No activity found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <x-pagination :paginator="$activities" />
        </div>
    </div>
</x-app-layout>
