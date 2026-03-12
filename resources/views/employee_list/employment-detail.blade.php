<x-app-layout :title="'Employment Data'">
    <x-slot name="childSidebar">
        <x-child-sidebar :karyawan="$karyawan" />
    </x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

        <!-- ========================= EMPLOYMENT DATA ========================= -->
        <div x-data="{ editEmployment: {{ $errors->any() ? 'true' : 'false' }} }" class="grid grid-cols-1 lg:grid-cols-12 gap-4 mt-6">

            <!-- Title + Description -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-semibold mb-1 text-gray-800 dark:text-gray-100">Employment Data</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Your data information related to company.
                </p>
            </div>

            <!-- VIEW MODE (DEFAULT) -->
            <div class="lg:col-span-7" x-show="!editEmployment">
                <ul class="space-y-1">

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Employee ID</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->employmentInfo->employee_id ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Organization name</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->employmentInfo->organization->name ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Job position</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->employmentInfo->jobPosition->name ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Job level</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->employmentInfo->jobLevel->name ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Employment status</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->employmentInfo->employment_status ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Join date</div>

                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{-- Tanggal Join --}}
                            {{ $karyawan->employmentInfo->join_date
                                ? \Carbon\Carbon::parse($karyawan->employmentInfo->join_date)->format('d M Y')
                                : '-'
                            }}

                            @php
                                if ($karyawan->employmentInfo->join_date) {
                                    $start = \Carbon\Carbon::parse($karyawan->employmentInfo->join_date);
                                    $now   = \Carbon\Carbon::now();
                                    $diff  = $start->diff($now);
                                    $durationText = "{$diff->y} Year {$diff->m} Month {$diff->d} Day";
                                } else {
                                    $durationText = null;
                                }
                            @endphp

                            @if ($durationText)
                                <span class="px-2 py-0.5 text-xs bg-gray-100 dark:bg-gray-700 rounded-full ml-2">
                                    {{ $durationText }}
                                </span>
                            @endif
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Class</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->employmentInfo->classes->name ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Grade</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->employmentInfo->classes->grade->name ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">
                            Approval line
                        </div>

                        <div class="flex-1 text-gray-800 dark:text-gray-100">

                            @php
                                $approval = $karyawan->employmentInfo->approvalLine ?? null;

                                $approvalId   = $approval->employmentInfo->employee_id ?? null;
                                $approvalName = $approval->name ?? null;

                                $result = $approvalId || $approvalName
                                            ? trim(($approvalId ?? '') . ' - ' . ($approvalName ?? ''))
                                            : '-';
                            @endphp

                            {{ $result }}
                        </div>
                    </li>


                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Manager</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            @php
                                $approval = $karyawan->employmentInfo->manager ?? null;

                                $approvalId   = $approval->employmentInfo->employee_id ?? null;
                                $approvalName = $approval->name ?? null;

                                $result = $approvalId || $approvalName
                                            ? trim(($approvalId ?? '') . ' - ' . ($approvalName ?? ''))
                                            : '-';
                            @endphp

                            {{ $result }}
                        </div>
                    </li>
                </ul>
            </div>

            <!-- EDIT MODE (FORM) -->
            <div class="lg:col-span-7" x-show="editEmployment" x-transition>
                <form method="POST" action="{{ route('employee.updateEmployment', $karyawan->id) }}" class="space-y-1">
                    @csrf
                    @method('PUT')

                    {{-- Employee ID --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Employee ID</label>
                        <div class="flex-1">
                            <input type="text" name="employee_id" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('employee_id', $karyawan->employmentInfo->employee_id) }}">
                        </div>
                    </div>

                    {{-- Organization name --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">
                            Organization name
                        </label>

                        <div class="flex-1">
                            <select required name="organization_id"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="">Select organization</option>

                                @php
                                    $selectedOrg = old('organization_id', $karyawan->employmentInfo->organization_id ?? null);
                                @endphp

                                @foreach ($organizations as $org)
                                    <option value="{{ $org->id }}" {{ $selectedOrg == $org->id ? 'selected' : '' }}>
                                        {{ $org->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">
                            Job position
                        </label>

                        <div class="flex-1">
                            <select required name="job_position_id"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="">Select job position</option>

                                @php
                                    $selectedJobPos = old('job_position_id', $karyawan->employmentInfo->job_position_id ?? null);
                                @endphp

                                @foreach ($jobpositions as $jobposition)
                                    <option value="{{ $jobposition->id }}" {{ $selectedJobPos == $jobposition->id ? 'selected' : '' }}>
                                        {{ $jobposition->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">
                            Job level
                        </label>

                        <div class="flex-1">
                            <select required name="job_level_id"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="">Select job level</option>

                                @php
                                    $selectedJobLev = old('job_level_id', $karyawan->employmentInfo->job_level_id ?? null);
                                @endphp

                                @foreach ($joblevels as $joblevel)
                                    <option value="{{ $joblevel->id }}" {{ $selectedJobLev == $joblevel->id ? 'selected' : '' }}>
                                        {{ $joblevel->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Employment Status --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Employment status</label>
                        <div class="flex-1">
                            <select name="employment_status" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">

                                <option value="">-</option>

                                @php
                                    $value = old('employment_status', $karyawan->employmentInfo->employment_status);
                                @endphp

                                <option value="Permanent" {{ $value === 'Permanent' ? 'selected' : '' }}>Permanent</option>
                                <option value="Contract"  {{ $value === 'Contract' ? 'selected' : '' }}>Contract</option>
                                <option value="Probation" {{ $value === 'Probation' ? 'selected' : '' }}>Probation</option>
                                <option value="Intern"    {{ $value === 'Intern' ? 'selected' : '' }}>Intern</option>

                            </select>
                        </div>
                    </div>

                    {{-- Join date --}}
                    <div class="py-2 flex items-start relative">
                        <!-- LABEL -->
                        <label class="w-40 pt-2 font-medium text-gray-700 dark:text-gray-300">
                            Join date
                        </label>

                        <!-- INPUT + FLATPICKR -->
                        <div class="flex-1 relative"
                            x-data
                            x-init="flatpickr($refs.join_date, { dateFormat:'Y-m-d', allowInput:true })">

                            <input
                                type="text"
                                name="join_date"
                                x-ref="join_date" required
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500"
                                value="{{ old('join_date', $karyawan->employmentInfo->join_date) }}"
                            >

                            <!-- ICON TRIGGER -->
                            <span class="absolute right-3 top-2.5 text-gray-500 dark:text-gray-400 cursor-pointer"
                                @click="$refs.join_date._flatpickr.open()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </span>
                        </div>
                    </div>


                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">
                            Class
                        </label>

                        <div class="flex-1">
                            <select required name="class_id"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="">Select class</option>

                                @php
                                    $selectedClass = old('class_id', $karyawan->employmentInfo->class_id ?? null);
                                @endphp

                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">
                            Approval line
                        </label>

                        <div class="flex-1">
                            <select required name="approval_line_id"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="">Select approval line</option>
                                @php
                                    $selectedApprovalLine = old(
                                        'approval_line_id',
                                        $karyawan->employmentInfo->approval_line_id ?? null
                                    );
                                @endphp

                                @foreach ($karyawans as $emp)
                                    <option value="{{ $emp->id }}" {{ $selectedApprovalLine == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->employmentInfo->employee_id }} - {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">
                            Manager
                        </label>

                        <div class="flex-1">
                            <select required name="manager_id"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="">Select manager</option>
                                @php
                                    $selectedManager = old(
                                        'manager_id',
                                        $karyawan->employmentInfo->manager_id ?? null
                                    );
                                @endphp

                                @foreach ($karyawans as $emp)
                                    <option value="{{ $emp->id }}" {{ $selectedManager == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->employmentInfo->employee_id }} - {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Save
                        </button>

                        <button type="button"
                            @click="editEmployment = false"
                            class="text-gray-800 dark:text-gray-100 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>


            <!-- Edit Button -->
            <div class="lg:col-span-2 flex items-start" x-show="!editEmployment">
                <button
                    @click="editEmployment = true"
                    class="text-gray-800 dark:text-gray-100 px-4 py-2 text-sm rounded-lg border border-gray-300 hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">
                    Edit
                </button>
            </div>

        </div>


        <div class="border-b border-gray-200 dark:border-gray-700 my-6"></div>

        <!-- ========================= SUBORDINATE ========================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 pb-8">
            <!-- Title -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-semibold mb-1 text-gray-800 dark:text-gray-100">
                    Subordinate
                </h3>
            </div>

            <!-- =================== VIEW MODE =================== -->
            <div class="lg:col-span-7">

            </div>
        </div>


    </div>
</x-app-layout>
