<x-app-layout :title="'Job Level'">

<div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">
            Job Level
        </h1>

        <!-- Add Job Level (Dropdown) -->
        <div x-data="{ open: false }" class="relative">
            <button
                @click="open = !open"
                class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm shadow
                    hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition">
                Add Job Level
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <!-- Dropdown -->
            <div
                x-show="open"
                @click.away="open = false"
                x-transition
                class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 shadow-lg border border-gray-200
                    dark:border-gray-700 rounded-xl overflow-hidden z-50">

                <button
                    @click="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'add-job-level' }))"
                    class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100
                        dark:hover:bg-gray-700">
                    Single Add
                </button>

                <a href="/"
                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100
                        dark:hover:bg-gray-700">
                    Bulk Add
                </a>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-4">

        <!-- Show Entries -->
        <form method="GET" class="flex items-center gap-3">
            <span class="text-gray-500 dark:text-gray-400">Show</span>

            <div class="relative z-20">
                <select name="limit" onchange="this.form.submit()"
                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                    h-9 appearance-none rounded-lg border border-gray-300 bg-transparent pr-8 pl-3 text-sm
                    text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                    @foreach ([5,10,25,50,100] as $item)
                        <option value="{{ $item }}" {{ $limit == $item ? 'selected' : '' }}
                            class="dark:bg-gray-900 dark:text-gray-400">
                            {{ $item }}
                        </option>
                    @endforeach
                </select>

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
            action="{{ route('job_level.index') }}"
            placeholder="Search job level..."
        />

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto overflow-y-hidden border border-gray-200 dark:border-gray-700 rounded-xl">
        <table class="min-w-max w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900/40">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Job level code</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Job level name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($job_levels as $job_level)
                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">
                        <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $job_level->code }}</td>
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $job_level->name }}</td>
                        <td class="px-4 py-3">
                            @php
                                $isActive = $job_level->status === 'active';
                                $badgeClass = $isActive
                                    ? 'bg-green-100 text-green-700 border-green-300 dark:bg-green-800/20 dark:text-green-300 dark:border-green-700'
                                    : 'bg-red-100 text-red-700 border-red-300 dark:bg-red-800/20 dark:text-red-300 dark:border-red-700';
                                $label = ucfirst($job_level->status);
                            @endphp

                            <span class="px-2.5 py-1 text-xs font-medium rounded-full border {{ $badgeClass }}">
                                {{ $label }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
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
                                    <button
                                        @click="
                                            open = false;
                                            window.dispatchEvent(new CustomEvent('open-modal', {
                                                detail: 'edit-job-level-{{ $job_level->id }}'
                                            }));
                                        "
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700
                                            hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700/60"
                                    >
                                        Edit
                                    </button>

                                    <!-- Status toggle (Set active / Set inactive) -->
                                    <form action="{{ route('job_level.toggle_status', $job_level->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="w-full flex items-center gap-2 px-4 py-2 text-sm
                                                text-gray-700 hover:bg-gray-100
                                                dark:text-gray-200 dark:hover:bg-gray-700/60">
                                            {{ $isActive ? 'Set inactive' : 'Set active' }}
                                        </button>
                                    </form>

                                    <!-- Trigger Delete Modal -->
                                    <button @click="
                                            open = false;
                                            window.dispatchEvent(new CustomEvent('open-modal', {
                                                detail: 'delete-job-level-{{ $job_level->id }}'
                                            }));" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700
                                            hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700/60">
                                        Permanently delete
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>

                    @include('job_level.edit_modal', ['job_level' => $job_level])
                    @include('job_level.delete_modal', ['job_level' => $job_level])

                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                            No job level found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <x-pagination :paginator="$job_levels" />
    </div>

</div>

@include('job_level.add_modal')

</x-app-layout>
