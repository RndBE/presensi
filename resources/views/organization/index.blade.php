<x-app-layout :title="'Organization'">

<div x-data="{ tab: 'chart' }" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">
            Organization
        </h1>

        <!-- Add Job Organization (Dropdown) -->
        <div x-data="{ open: false }" class="relative">
            <button
                @click="open = !open"
                class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm shadow
                    hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition">
                Add Organization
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
                    @click="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'add-organization' }))"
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

    <!-- =========================== -->
    <!--            TABS             -->
    <!-- =========================== -->
    <div class="flex gap-3 border-b border-gray-300 dark:border-gray-700 mb-4">
        <!-- Chart -->
        <button @click="tab = 'chart'"
            class="px-4 py-2 text-sm font-medium"
            :class="tab === 'chart'
                ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400'
                : 'text-gray-600 dark:text-gray-400'">
            Chart View
        </button>

        <!-- Table -->
        <button @click="tab = 'table'"
            class="px-4 py-2 text-sm font-medium"
            :class="tab === 'table'
                ? 'border-b-2 border-blue-600 text-blue-600 dark:text-blue-400'
                : 'text-gray-600 dark:text-gray-400'">
            Table View
        </button>

    </div>


    <!-- =========================== -->
    <!--        TABLE VIEW           -->
    <!-- =========================== -->
    <div x-show="tab === 'table'" x-cloak>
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

            <!-- Search + Add Button Area -->
            <div class="flex items-center gap-3">
                <!-- Search -->
                <x-search
                    name="search"
                    :value="$search"
                    action="{{ route('organization.index') }}"
                    placeholder="Search organization..."
                />
            </div>

        </div>


        <!-- TABLE -->
        <div class="overflow-x-auto overflow-y-hidden border border-gray-200 dark:border-gray-700 rounded-xl">
            <table class="min-w-max w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/40">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Organization code</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Organization name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Parent organization</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">

                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($organizations as $organization)
                        <tr class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $organization->code }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $organization->name }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $organization->parent->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $isActive = $organization->status === 'active';
                                    $badgeClass = $isActive
                                        ? 'bg-green-100 text-green-700 border-green-300 dark:bg-green-800/20 dark:text-green-300 dark:border-green-700'
                                        : 'bg-red-100 text-red-700 border-red-300 dark:bg-red-800/20 dark:text-red-300 dark:border-red-700';
                                    $label = ucfirst($organization->status);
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
                                                    detail: 'edit-organization-{{ $organization->id }}'
                                                }));
                                            "
                                            class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700
                                                hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700/60"
                                        >
                                            Edit
                                        </button>

                                        <!-- Status toggle (Set active / Set inactive) -->
                                        <form action="{{ route('organization.toggle_status', $organization->id) }}" method="POST">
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
                                                    detail: 'delete-organization-{{ $organization->id }}'
                                                }));" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700
                                                hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700/60">
                                            Permanently delete
                                        </button>
                                    </div>
                                </div>
                            </td>

                        </tr>
                        @include('organization.edit_modal', ['organization' => $organization])
                        @include('organization.delete_modal', ['organization' => $organization])
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                No job position found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <x-pagination :paginator="$organizations" />
        </div>
    </div>



    <!-- =========================== -->
    <!--        CHART VIEW           -->
    <!-- =========================== -->
    <div x-show="tab === 'chart'" x-cloak>
        <div class="border-gray-100 dark:border-gray-800">
            <div x-data="{ activeTab: 'horizontal' }">

                <!-- TAB NAV -->
                <div class="rounded-t-xl border border-gray-200 p-3 dark:border-gray-800">
                    <nav class="inline-flex gap-2 rounded-lg bg-gray-100 p-1 dark:bg-gray-900">
                        <button
                            class="inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200 ease-in-out"
                            :class="activeTab === 'horizontal' ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-white/[0.03] dark:text-white' : 'bg-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                            @click="activeTab = 'horizontal'"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-diagram-3" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M6 3.5A1.5 1.5 0 0 1 7.5 2h1A1.5 1.5 0 0 1 10 3.5v1A1.5 1.5 0 0 1 8.5 6v1H14a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-1 0V8h-5v.5a.5.5 0 0 1-1 0V8h-5v.5a.5.5 0 0 1-1 0v-1A.5.5 0 0 1 2 7h5.5V6A1.5 1.5 0 0 1 6 4.5zM8.5 5a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5zM0 11.5A1.5 1.5 0 0 1 1.5 10h1A1.5 1.5 0 0 1 4 11.5v1A1.5 1.5 0 0 1 2.5 14h-1A1.5 1.5 0 0 1 0 12.5zm1.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm4.5.5A1.5 1.5 0 0 1 7.5 10h1a1.5 1.5 0 0 1 1.5 1.5v1A1.5 1.5 0 0 1 8.5 14h-1A1.5 1.5 0 0 1 6 12.5zm1.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm4.5.5a1.5 1.5 0 0 1 1.5-1.5h1a1.5 1.5 0 0 1 1.5 1.5v1a1.5 1.5 0 0 1-1.5 1.5h-1a1.5 1.5 0 0 1-1.5-1.5zm1.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z"/>
                            </svg>
                        </button>
                        <button
                            class="inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200 ease-in-out"
                            :class="activeTab === 'vertical' ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-white/[0.03] dark:text-white' : 'bg-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                            @click="activeTab = 'vertical'"
                        >
                            <svg class="transform rotate-270" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-diagram-3" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M6 3.5A1.5 1.5 0 0 1 7.5 2h1A1.5 1.5 0 0 1 10 3.5v1A1.5 1.5 0 0 1 8.5 6v1H14a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-1 0V8h-5v.5a.5.5 0 0 1-1 0V8h-5v.5a.5.5 0 0 1-1 0v-1A.5.5 0 0 1 2 7h5.5V6A1.5 1.5 0 0 1 6 4.5zM8.5 5a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5zM0 11.5A1.5 1.5 0 0 1 1.5 10h1A1.5 1.5 0 0 1 4 11.5v1A1.5 1.5 0 0 1 2.5 14h-1A1.5 1.5 0 0 1 0 12.5zm1.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm4.5.5A1.5 1.5 0 0 1 7.5 10h1a1.5 1.5 0 0 1 1.5 1.5v1A1.5 1.5 0 0 1 8.5 14h-1A1.5 1.5 0 0 1 6 12.5zm1.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm4.5.5a1.5 1.5 0 0 1 1.5-1.5h1a1.5 1.5 0 0 1 1.5 1.5v1a1.5 1.5 0 0 1-1.5 1.5h-1a1.5 1.5 0 0 1-1.5-1.5zm1.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z"/>
                            </svg>
                        </button>
                    </nav>
                </div>

                <!-- TAB CONTENT -->
                <div class="rounded-b-xl border border-t-0 border-gray-200 p-6 pt-4 dark:border-gray-800">

                    <!-- HORIZONTAL CHART -->
                    <div x-show="activeTab === 'horizontal'" style="display: none;">
                        <div id="jobChartHorizontal"></div>
                    </div>

                    <!-- VERTICAL CHART (ke kanan) -->
                    <div x-show="activeTab === 'vertical'" style="display: none;">
                        <div id="jobChartVertical"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // ============================
        // CUSTOM TEMPLATE DISCO
        // ============================
        OrgChart.templates.disco = Object.assign({}, OrgChart.templates.ula);
        OrgChart.templates.disco.size = [230, 65];
        OrgChart.templates.disco.node =
            `<rect x="0" y="0" height="{h}" width="{w}" fill="#ffffff" stroke-width="2" stroke="#eeeeee"></rect>
            <line x1="0" y1="2.5" x2="230" y2="2.5" stroke-width="5" stroke="#B40404"></line>`;
        OrgChart.templates.disco.field_0 =
            `<text width="180" style="font-size: 16px;" font-weight="bold"
                fill="#000000" x="15" y="28" text-anchor="start">{val}</text>`;
        OrgChart.templates.disco.field_1 =
            `<text width="210" text-overflow="multiline" style="font-size: 14px;"
                font-weight="bold" fill="#afafaf" x="15" y="47" text-anchor="start">{val}</text>`;
        OrgChart.templates.disco.nodeMenuButton =
            `<g style="cursor:pointer;" transform="matrix(1,0,0,1,210,57)" data-ctrl-n-menu-id="{id}">
                <rect x="-4" y="-10" fill="#000000" fill-opacity="0" width="22" height="22"></rect>
                <circle cx="4" cy="0" r="2" fill="#636363"></circle>
                <circle cx="9" cy="0" r="2" fill="#636363"></circle>
                <circle cx="14" cy="0" r="2" fill="#636363"></circle>
            </g>`;
        OrgChart.templates.disco.link =
            `<path stroke-linejoin="round" stroke="#cccccc" stroke-width="2" fill="none" d="{edge}" />`;

        // ============================
        // LOAD DATA
        // ============================
        fetch("{{ route('organization.chart_data') }}")
            .then(res => res.json())
            .then(nodes => {

                // Horizontal chart
                var chartHorizontal = new OrgChart(document.getElementById("jobChartHorizontal"), {
                    template: "disco",
                    enableSearch: false,
                    toolbar: false,
                    levelSeparation: 50,
                    mouseScrool: OrgChart.action.zoom,
                    nodeMouseClick: OrgChart.action.none,
                    scaleInitial: OrgChart.match.boundary,
                    nodeBinding: { field_0: "name", field_1: "title" }
                });
                chartHorizontal.load(nodes);

                // Vertical chart (ke kanan)
                var chartVertical = new OrgChart(document.getElementById("jobChartVertical"), {
                    template: "disco",
                    enableSearch: false,
                    toolbar: false,
                    levelSeparation: 50,
                    mouseScrool: OrgChart.action.zoom,
                    nodeMouseClick: OrgChart.action.none,
                    orientation: OrgChart.orientation.left,
                    scaleInitial: OrgChart.match.boundary,
                    nodeBinding: { field_0: "name", field_1: "title" }
                });
                chartVertical.load(nodes);
            });
    });
    </script>

</div>
@include('organization.add_modal')
</x-app-layout>
