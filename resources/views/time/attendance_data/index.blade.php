<x-app-layout :title="'Attendance Data'">
    <div x-data="editSidebar()">

        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

            <!-- ================= HEADER ================= -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                    Attendance Data
                </h1>

                <form method="GET" id="filterForm" class="flex flex-col md:flex-row items-center gap-3">
                    <!-- DATE PICKER -->
                    <div class="relative w-full md:w-40">
                        <input
                            type="text"
                            name="date"
                            id="datePicker"
                            placeholder="Select date"
                            value="{{ request('date') }}"
                            class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                                bg-white dark:bg-gray-900 px-4 py-2.5 text-sm
                                text-gray-800 dark:text-gray-200 placeholder:text-gray-400
                                focus:border-blue-500 focus:ring-blue-300"
                            autocomplete="off"
                        >

                        <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <svg width="20" height="20" fill="currentColor">
                                <path d="M6.75 2a.75.75 0 0 1 .75.75V4h5V2.75a.75.75 0 0 1 1.5 0V4h1A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4h1V2.75A.75.75 0 0 1 6.75 2Zm8 6.5H5.25a.75.75 0 0 0 0 1.5h9.5a.75.75 0 0 0 0-1.5Z"/>
                            </svg>
                        </span>
                    </div>

                    <!-- SEARCH -->
                    <input
                        type="text"
                        name="search"
                        placeholder="Search user..."
                        value="{{ request('search') }}"
                        class="h-11 rounded-lg border border-gray-300 dark:border-gray-700
                            bg-white dark:bg-gray-900 px-4 py-2 text-sm w-full md:w-48
                            text-gray-800 dark:text-gray-200 placeholder:text-gray-400"
                        onkeydown="if(event.key==='Enter'){ document.getElementById('filterForm').submit(); }"
                    >

                    <!-- LIMIT -->
                    <select
                        name="limit"
                        class="h-11 rounded-lg border border-gray-300 dark:border-gray-700
                            bg-white dark:bg-gray-900 px-3 py-2 text-sm
                            text-gray-800 dark:text-gray-200"
                        onchange="document.getElementById('filterForm').submit()"
                    >
                        <option value="10" {{ $limit == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $limit == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $limit == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </form>

            </div>


            <!-- ================= SUMMARY CARDS ================= -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="md:col-span-2 rounded-xl overflow-hidden border border-green-300 dark:border-green-700">
                    <!-- HEADER HIJAU -->
                    <div class="bg-green-300 dark:bg-green-800 px-5 py-3">
                        <h3 class="text-lg font-semibold text-green-900 dark:text-green-100">
                            Present
                        </h3>
                    </div>
                    <!-- ISI CARD -->
                    <div class="p-5 bg-white dark:bg-gray-900">
                        <div class="grid grid-cols-2 md:grid-cols-6 gap-4 text-gray-700 dark:text-gray-300">

                            <div class="text-center">
                                <div class="text-xl font-bold">{{ $summary['on_time'] }}</div>
                                <div class="text-sm mt-1">On time</div>
                            </div>

                            <div class="text-center">
                                <div class="text-xl font-bold">{{ $summary['late'] }}</div>
                                <div class="text-sm mt-1">Late clock in</div>
                            </div>

                            <div class="text-center">
                                <div class="text-xl font-bold">{{ $summary['early_out'] }}</div>
                                <div class="text-sm mt-1">Early clock out</div>
                            </div>

                            <div class="text-center">
                                <div class="text-xl font-bold">{{ $summary['no_clock_in'] }}</div>
                                <div class="text-sm mt-1">No clock in</div>
                            </div>

                            <div class="text-center">
                                <div class="text-xl font-bold">{{ $summary['no_clock_out'] }}</div>
                                <div class="text-sm mt-1">No clock out</div>
                            </div>

                            <div class="text-center">
                                <div class="text-xl font-bold">{{ $summary['invalid'] }}</div>
                                <div class="text-sm mt-1">Invalid</div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="rounded-xl overflow-hidden border border-red-300 dark:border-red-700">
                    <div class="bg-red-300 dark:bg-red-800 px-5 py-3">
                        <h3 class="text-lg font-semibold text-red-900 dark:text-red-100">
                            Away
                        </h3>
                    </div>

                    <div class="p-5 bg-white dark:bg-gray-900">

                        <div class="grid grid-cols-3 gap-4 text-gray-700 dark:text-gray-300 text-center">

                            <div>
                                <div class="text-xl font-bold">{{ $summary['absent'] }}</div>
                                <div class="text-sm mt-1">Absent</div>
                            </div>

                            <div>
                                <div class="text-xl font-bold">{{ $summary['day_off'] }}</div>
                                <div class="text-sm mt-1">Day off</div>
                            </div>

                            <div>
                                <div class="text-xl font-bold">{{ $summary['time_off'] }}</div>
                                <div class="text-sm mt-1">Time off</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= TABLE ================= -->
            <div class="w-full overflow-x-auto">
                <div class="inline-block min-w-full align-middle">
                    <div class="overflow-x-auto overflow-visible relative">
                        <table class="min-w-full relative border border-gray-200 dark:border-gray-700 rounded-lg overflow-visible">

                            <thead class="bg-gray-100 dark:bg-gray-700/50 text-gray-700 dark:text-gray-300">
                                <tr>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Employee</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Date</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Shift</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Schedule In</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Schedule Out</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Clock In</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Clock Out</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Photo</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Location</th>
                                    <th class="px-4 py-3 text-left whitespace-nowrap">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                                @forelse ($presensis as $item)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">

                                        <!-- Employee -->
                                        <td class="px-4 py-3 text-gray-800 dark:text-gray-200 whitespace-nowrap">
                                            {{ $item->name }}
                                        </td>

                                        <!-- Date -->
                                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                            {{ $item->tanggal }}
                                        </td>

                                        <!-- SHIFT BADGE -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @php
                                                $shiftName = 'Office';
                                                $colors = [
                                                    'Office' => 'bg-blue-100 text-blue-700 border-blue-300',
                                                    'WFH'    => 'bg-purple-100 text-purple-700 border-purple-300',
                                                    'WFO'    => 'bg-green-100 text-green-700 border-green-300',
                                                ];
                                                $colorClass = $colors[$shiftName] ?? 'bg-gray-100 text-gray-700 border-gray-300';
                                            @endphp

                                            <span class="px-3 py-1 rounded-full border text-xs font-semibold {{ $colorClass }}">
                                                {{ $shiftName }}
                                            </span>
                                        </td>

                                        <!-- Schedule In -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm font-medium text-green-600 dark:text-green-400">
                                                09:00
                                            </span>
                                        </td>

                                        <!-- Schedule Out -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm font-medium text-red-600 dark:text-red-400">
                                                17:00
                                            </span>
                                        </td>

                                        <!-- Clock In -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm font-medium text-green-600 dark:text-green-400">
                                                {{ $item->clock_in ?? '-' }}
                                            </span>
                                        </td>

                                        <!-- Clock Out -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-sm font-medium text-red-600 dark:text-red-400">
                                                {{ $item->clock_out ?? '-' }}
                                            </span>
                                        </td>

                                        <!-- PHOTO -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex gap-2">
                                                @if ($item->photo_in)
                                                    <img src="{{ asset('storage/' . $item->photo_in) }}"
                                                        class="h-10 w-10 rounded object-cover cursor-pointer shrink-0"
                                                        @click="$dispatch('open-image', { src: '{{ asset('storage/' . $item->photo_in) }}' })">
                                                @endif

                                                @if ($item->photo_out)
                                                    <img src="{{ asset('storage/' . $item->photo_out) }}"
                                                        class="h-10 w-10 rounded object-cover cursor-pointer shrink-0"
                                                        @click="$dispatch('open-image', { src: '{{ asset('storage/' . $item->photo_out) }}' })">
                                                @endif
                                            </div>
                                        </td>

                                        <!-- LOCATION -->
                                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 min-w-[200px]">
                                            <div class="mb-2">
                                                <strong>IN:</strong>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $item->alamat_in }}
                                                </div>

                                                @if ($item->latitude_in)
                                                    <a href="https://maps.google.com/?q={{ $item->latitude_in }},{{ $item->longitude_in }}"
                                                        class="text-blue-600 underline dark:text-blue-400"
                                                        target="_blank">
                                                        {{ $item->latitude_in }}, {{ $item->longitude_in }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </div>

                                            <div>
                                                <strong>OUT:</strong>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $item->alamat_out }}
                                                </div>

                                                @if ($item->latitude_out)
                                                    <a href="https://maps.google.com/?q={{ $item->latitude_out }},{{ $item->longitude_out }}"
                                                        class="text-blue-600 underline dark:text-blue-400"
                                                        target="_blank">
                                                        {{ $item->latitude_out }}, {{ $item->longitude_out }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </div>
                                        </td>

                                        <!-- ACTION -->
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <div x-data="{ open:false }" class="relative inline-block text-left">
                                                <button @click="open = !open"
                                                    class="inline-flex items-center gap-1 rounded-md bg-white px-3 py-1.5 text-sm font-medium
                                                            text-gray-700 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50 transition
                                                            dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-700 dark:hover:bg-gray-700/50">
                                                    Action
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                        class="h-4 w-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m19 9-7 7-7-7" />
                                                    </svg>
                                                </button>

                                                <div x-show="open" x-transition @click.away="open=false"
                                                    class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800
                                                        rounded-lg shadow-lg ring-1 ring-gray-200 dark:ring-gray-700 z-50">
                                                    <a href="#"
                                                        @click.prevent="
                                                            openEdit = true;
                                                            editData = {
                                                                id: {{ $item->id }},
                                                                name: '{{ $item->name }}',
                                                                tanggal: '{{ $item->tanggal }}',
                                                                clock_in: '{{ $item->clock_in }}',
                                                                clock_out: '{{ $item->clock_out }}',
                                                                alamat_in: `{{ $item->alamat_in }}`,
                                                                alamat_out: `{{ $item->alamat_out }}`,
                                                                lat_in: '{{ $item->latitude_in }}',
                                                                lon_in: '{{ $item->longitude_in }}',
                                                                lat_out: '{{ $item->latitude_out }}',
                                                                lon_out: '{{ $item->longitude_out }}'
                                                            };
                                                            open = false;
                                                        "
                                                        class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700/60 text-gray-700 dark:text-gray-300">
                                                        Edit
                                                    </a>


                                                    <button class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50
                                                                dark:hover:bg-gray-700/60">
                                                        Delete
                                                    </button>
                                                </div>

                                            </div>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="10" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                            No data found.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>




            <!-- ================= PAGINATION ================= -->
            <div class="mt-4">
                {{ $presensis->links() }}
            </div>

        </div>

        <!-- ================= IMAGE PREVIEW MODAL ================= -->
        <div x-data="{ show:false, image:'' }" @open-image.window="image = $event.detail.src; show = true;" x-show="show" x-transition class="fixed inset-0 bg-black/70 flex items-center justify-center z-50" @click.self="show=false">
            <img :src="image" class="max-w-xl rounded-lg shadow-lg">
            <button class="absolute top-5 right-5 text-white text-2xl" @click="show=false">x</button>
        </div>

        <!-- ================= RIGHT EDIT SIDEBAR ================= -->
        <div
            x-show="openEdit"
            x-transition
            class="fixed inset-0 z-[999] flex justify-end bg-black/40"
            @click.self="close()">

            <div
                x-transition:enter="transform transition ease-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="w-full max-w-md bg-white dark:bg-gray-900 h-full shadow-xl p-6 overflow-y-auto">

                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">
                    Edit Attendance
                </h2>

                <form method="POST" x-bind:action="'{{ route('time.attendance.update', ':id') }}'.replace(':id', editData.id)">
                    @csrf
                    <!-- NAME -->
                    <div class="mb-4">
                        <label class="text-sm text-gray-600 dark:text-gray-400">Employee</label>
                        <input type="text" class="w-full input" x-model="editData.name" disabled>
                    </div>

                    <!-- DATE -->
                    <div class="mb-4">
                        <label class="text-sm text-gray-600 dark:text-gray-400">Date</label>
                        <input type="text" class="w-full input" x-model="editData.tanggal" disabled>
                    </div>

                    <!-- CLOCK IN -->
                    <div class="mb-4">
                        <div class="mb-4">
                            <label class="text-sm text-gray-600 dark:text-gray-400">Clock In</label>

                            <div class="relative">
                                <input type="time" name="clock_in"
                                    onclick="this.showPicker()"
                                    x-model="editData.clock_in = '{{ \Carbon\Carbon::parse($item->clock_in)->format('H:i') }}'"
                                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                                        dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300
                                        bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 dark:border-gray-700
                                        dark:bg-gray-900 dark:text-white/90">

                                <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                    <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M3.04175 9.99984C3.04175 6.15686 6.1571 3.0415 10.0001 3.0415C13.8431 3.0415 16.9584 6.15686 16.9584 9.99984C16.9584 13.8428 13.8431 16.9582 10.0001 16.9582C6.1571 16.9582 3.04175 13.8428 3.04175 9.99984ZM10.0001 1.5415C5.32867 1.5415 1.54175 5.32843 1.54175 9.99984C1.54175 14.6712 5.32867 18.4582 10.0001 18.4582C14.6715 18.4582 18.4584 14.6712 18.4584 9.99984C18.4584 5.32843 14.6715 1.5415 10.0001 1.5415ZM9.99998 10.7498C9.58577 10.7498 9.24998 10.4141 9.24998 9.99984V5.4165C9.24998 5.00229 9.58577 4.6665 9.99998 4.6665C10.4142 4.6665 10.75 5.00229 10.75 5.4165V9.24984H13.3334C13.7476 9.24984 14.0834 9.58562 14.0834 9.99984C14.0834 10.4141 13.7476 10.7498 13.3334 10.7498H10.0001H9.99998Z">
                                        </path>
                                    </svg>
                                </span>
                            </div>
                        </div>

                    </div>

                    <!-- CLOCK OUT -->
                    <div class="mb-4">
                        <div class="mb-4">
                            <label class="text-sm text-gray-600 dark:text-gray-400">Clock Out</label>

                            <div class="relative">
                                <input type="time" name="clock_out"
                                    onclick="this.showPicker()"
                                    x-model="editData.clock_out = '{{ \Carbon\Carbon::parse($item->clock_in)->format('H:i') }}'"
                                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                                        dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300
                                        bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 dark:border-gray-700
                                        dark:bg-gray-900 dark:text-white/90">

                                <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                    <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M3.04175 9.99984C3.04175 6.15686 6.1571 3.0415 10.0001 3.0415C13.8431 3.0415 16.9584 6.15686 16.9584 9.99984C16.9584 13.8428 13.8431 16.9582 10.0001 16.9582C6.1571 16.9582 3.04175 13.8428 3.04175 9.99984ZM10.0001 1.5415C5.32867 1.5415 1.54175 5.32843 1.54175 9.99984C1.54175 14.6712 5.32867 18.4582 10.0001 18.4582C14.6715 18.4582 18.4584 14.6712 18.4584 9.99984C18.4584 5.32843 14.6715 1.5415 10.0001 1.5415ZM9.99998 10.7498C9.58577 10.7498 9.24998 10.4141 9.24998 9.99984V5.4165C9.24998 5.00229 9.58577 4.6665 9.99998 4.6665C10.4142 4.6665 10.75 5.00229 10.75 5.4165V9.24984H13.3334C13.7476 9.24984 14.0834 9.58562 14.0834 9.99984C14.0834 10.4141 13.7476 10.7498 13.3334 10.7498H10.0001H9.99998Z">
                                        </path>
                                    </svg>
                                </span>
                            </div>
                        </div>

                    </div>

                    <!-- ALAMAT IN -->
                    <div class="mb-4">
                        <label class="text-sm text-gray-600 dark:text-gray-400">Alamat IN</label>
                        <textarea name="alamat_in" class="mt-1 w-full rounded-lg border px-3 py-2
                                dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="2" x-model="editData.alamat_in"></textarea>
                    </div>

                    <!-- KOORDINAT IN -->
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="text-sm text-gray-600 dark:text-gray-400">Lat IN</label>
                            <input name="latitude_in" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2
                                    dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" x-model="editData.lat_in">
                        </div>
                        <div>
                            <label class="text-sm text-gray-600 dark:text-gray-400">Lon IN</label>
                            <input name="longitude_in" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2
                                    dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" x-model="editData.lon_in">
                        </div>
                    </div>

                    <!-- ALAMAT OUT -->
                    <div class="mb-4">
                        <label class="text-sm text-gray-600 dark:text-gray-400">Alamat OUT</label>
                        <textarea name="alamat_out" class="mt-1 w-full rounded-lg border px-3 py-2
                                dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="2" x-model="editData.alamat_out"></textarea>
                    </div>

                    <!-- KOORDINAT OUT -->
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div>
                            <label class="text-sm text-gray-600 dark:text-gray-400">Lat OUT</label>
                            <input name="latitude_out" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2
                                    dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" x-model="editData.lat_out">
                        </div>
                        <div>
                            <label class="text-sm text-gray-600 dark:text-gray-400">Lon OUT</label>
                            <input name="longitude_out" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2
                                    dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" x-model="editData.lon_out">
                        </div>
                    </div>

                    <!-- SUBMIT -->
                    <button
                        class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        Save Changes
                    </button>

                </form>

                <!-- CLOSE BUTTON -->
                <button
                    @click="close()"
                    class="absolute top-4 right-4 text-gray-600 dark:text-gray-300 text-2xl">
                    ×
                </button>

            </div>

        </div>

        <script>
            flatpickr("#datePicker", {
                dateFormat: "Y-m-d",
                defaultDate: "{{ request('date') ?? now()->format('Y-m-d') }}",
                onChange: function() {
                    document.getElementById('filterForm').submit();
                }
            });
        </script>
        <script>
            function editSidebar() {
                return {
                    openEdit: false,
                    editData: {},

                    close() {
                        this.openEdit = false;
                    }
                }
            }
        </script>

    </div>
</x-app-layout>
