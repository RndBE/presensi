@props(['karyawan'])

<div class="child-sidebar-container flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">

    {{-- PROFILE --}}
    <div class="flex flex-col items-center text-center mb-8 mt-8">

        {{-- AVATAR --}}
        <div
            class="transition-all duration-300"
            :class="childSidebarToggle ? 'w-12 h-12' : 'w-24 h-24'"
        >
            @if ($karyawan->avatar)
                <img
                    src="{{ asset('storage/' . $karyawan->avatar->path) }}"
                    class="rounded-full border-2 border-gray-300 dark:border-gray-700 object-cover w-full h-full"
                >
            @else
                <div class="rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-xl font-bold text-gray-600 dark:text-gray-300 w-full h-full">
                    {{ strtoupper(collect(explode(' ', $karyawan->name))->map(fn($p) => $p[0])->join('')). ''}}
                </div>
            @endif
        </div>

        {{-- NAME --}}
        <h3
            class="mt-3 text-lg font-semibold text-gray-800 dark:text-white transition-all duration-300"
            :class="childSidebarToggle ? 'opacity-0 max-h-0 overflow-hidden' : 'opacity-100 max-h-20'"
        >
            {{ $karyawan->name }}
        </h3>

        {{-- JOB POSITION --}}
        <p
            class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-all duration-300"
            :class="childSidebarToggle ? 'opacity-0 max-h-0 overflow-hidden' : 'opacity-100 max-h-10'"
        >
            {{ $karyawan->employmentInfo->jobPosition->name ?? 'No Position' }}
        </p>

    </div>


    {{-- MENU --}}
    <nav>
        <ul class="flex flex-col gap-2 mb-6">

            {{-- GENERAL --}}
            <li>
                <x-dropdown label="General" :open="request()->routeIs('employee_list.detail')">
                    <x-slot:dropdownItems>

                        {{-- Personal – Active di route employee_list.detail --}}
                        <x-dropdown-link
                            href="{{ route('employee_list.personal-detail', $karyawan->id) }}"
                            label="Personal"
                            :active="request()->routeIs('employee_list.personal-detail')"
                        />

                        <x-dropdown-link href="{{ route('employee_list.employment-detail', $karyawan->id) }}"
                            label="Employment"
                            :active="request()->routeIs('employee_list.employment-detail')" />
                    </x-slot:dropdownItems>

                </x-dropdown>
            </li>

            {{-- PAYROLL --}}
            <li>
                <x-dropdown label="Payroll">
                    <x-slot:dropdownItems>
                        <x-dropdown-link href="{{ route('employee_list.payroll-detail', $karyawan->id) }}"
                            label="Payroll info"
                            :active="request()->routeIs('employee_list.payroll-detail')" />
                    </x-slot:dropdownItems>
                </x-dropdown>
            </li>

        </ul>
    </nav>

</div>
