<x-app-layout :title="'Attendance'">
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">
                Attendance
            </h1>

            {{-- Button Create per tab --}}
            {{-- Detect active tab --}}
            @php
                $activeTab = request()->routeIs('attendance.schedule') ? 'schedule'
                            : (request()->routeIs('attendance.shift') ? 'shift'
                            : 'break');

                $buttonLabel = [
                    'schedule' => 'Create Schedule',
                    'shift'    => 'Create Shift',
                    'break'    => 'Create Break',
                ][$activeTab];
            @endphp

            {{-- Button Create --}}
            <div x-data="{ open: false }" class="relative">
                <button
                    @click="open = !open"
                    class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm shadow
                        hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition">
                    {{ $buttonLabel }}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div
                    x-show="open"
                    x-transition
                    @click.away="open = false"
                    class="absolute right-0 mt-2 w-52 bg-white dark:bg-gray-800 rounded-xl shadow-lg border
                        border-gray-200 dark:border-gray-700 z-50 overflow-hidden">

                    {{-- Schedule dropdown --}}
                    @if($activeTab === 'schedule')
                        <a href="{{ route('attendance.schedule.createSingle') }}"
                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            Create single schedule
                        </a>
                        <a href="/"
                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            Create bulk schedule
                        </a>
                    @endif

                    {{-- Shift dropdown --}}
                    @if($activeTab === 'shift')
                        <a href="{{ route('attendance.shift.create') }}"
                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            Create single shift
                        </a>
                        <a href="/"
                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            Create bulk shift
                        </a>
                    @endif

                    {{-- Break dropdown --}}
                    @if($activeTab === 'break')
                        <a href="{{ route('attendance.break.create') }}"
                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            Create single break
                        </a>
                        <a href="/"
                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            Create bulk break
                        </a>
                    @endif

                </div>
            </div>

        </div>

        <!-- =========================== -->
        <!--            TABS (ROUTE)     -->
        <!-- =========================== -->
        <div class="flex gap-3 border-b border-gray-300 dark:border-gray-700 mb-4">

            <!-- Schedule -->
            <a href="{{ route('attendance.schedule') }}"
            class="px-4 py-2 text-sm font-medium
                {{ request()->routeIs('attendance.schedule')
                        ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400'
                        : 'text-gray-600 dark:text-gray-400'
                }}">
                Schedule
            </a>

            <!-- Shift -->
            <a href="{{ route('attendance.shift') }}"
            class="px-4 py-2 text-sm font-medium
                {{ request()->routeIs('attendance.shift')
                        ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400'
                        : 'text-gray-600 dark:text-gray-400'
                }}">
                Shift
            </a>

            <!-- Break -->
            <a href="{{ route('attendance.break') }}"
            class="px-4 py-2 text-sm font-medium
                {{ request()->routeIs('attendance.break')
                        ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400'
                        : 'text-gray-600 dark:text-gray-400'
                }}">
                Break
            </a>

        </div>


        <!-- =========================== -->
        <!--        PAGE CONTENT         -->
        <!-- =========================== -->
        @if($activeTab === 'schedule')
            @include('attendance.schedule.index')
        @elseif($activeTab === 'shift')
            @include('attendance.shift.index')
        @elseif($activeTab === 'break')
            @include('attendance.break.index')
        @endif

    </div>
</x-app-layout>
