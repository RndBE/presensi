<x-app-layout :title="'Add Employee'">

<div class="flex justify-center">
    <div class="w-full max-w-3xl bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-8">

        <!-- TITLE -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Add Employee</h1>
            <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
                Complete the following steps to add a new employee.
            </p>
        </div>

        <!-- WIZARD -->
        <div x-data="{ step: 1 }">
            <!-- Progress Indicator -->
            <div class="flex flex-wrap items-center justify-between mb-10">
                <template x-for="s in [1,2,3,4]">
                    <div class="w-1/2 sm:w-1/4 mb-4 sm:mb-0">
                        <div class="flex flex-col items-center text-center">
                            <div
                                class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full border-2"
                                :class="step > s
                                    ? 'bg-green-500 text-white border-green-500'
                                    : step === s
                                        ? 'bg-blue-600 text-white border-blue-600'
                                        : 'border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400'"
                            >
                                <!-- Jika sudah lewat step, tampilkan centang -->
                                <template x-if="step > s">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </template>
                                <!-- Jika step saat ini atau belum dilewati, tampilkan nomor -->
                                <template x-if="step <= s">
                                    <span x-text="s"></span>
                                </template>
                            </div>
                            <p class="text-xs sm:text-sm mt-2 text-gray-600 dark:text-gray-400"
                            x-show="s === 1">Personal data</p>
                            <p class="text-xs sm:text-sm mt-2 text-gray-600 dark:text-gray-400"
                            x-show="s === 2">Employment data</p>
                            <p class="text-xs sm:text-sm mt-2 text-gray-600 dark:text-gray-400"
                            x-show="s === 3">Payroll</p>
                            <p class="text-xs sm:text-sm mt-2 text-gray-600 dark:text-gray-400"
                            x-show="s === 4">Invite employee</p>
                        </div>
                    </div>
                </template>
            </div>


            <form action="{{ route('employee_list.store') }}" method="POST">
                @csrf

                <!-- ==================================== -->
                <!--  STEP 1 — PERSONAL INFORMATION       -->
                <!-- ==================================== -->
                <div x-show="step === 1" data-step="1" x-transition>
                    <h2 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">
                        Personal Data
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Name*</label>
                            <input type="text" name="name" required value="{{ old('name') }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 px-3 py-2" placeholder="Full Name">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Email*</label>
                            <input name="email" type="email" required value="{{ old('email') }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Phone number*</label>
                            <input name="phone_number" required type="text" value="{{ old('phone_number') }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                            @error('phone_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Place of birth*</label>
                            <input required name="place_of_birth" type="text" value="{{ old('place_of_birth') }}" class="w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                            @error('place_of_birth')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data
                            x-init="flatpickr($refs.birthdate, { dateFormat:'Y-m-d', allowInput:true })"
                            class="relative">

                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">
                                Birthdate*
                            </label>

                            <!-- ICON CALENDAR -->
                            <span class="absolute right-3 top-9 text-gray-500 dark:text-gray-400 cursor-pointer"
                                @click="$refs.birthdate._flatpickr.open()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </span>

                            <!-- INPUT DATE -->
                            <input required type="text"
                                x-ref="birthdate"
                                name="birthdate"
                                value="{{ old('birthdate') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                        dark:bg-gray-800 dark:text-gray-200 px-3 py-2 pr-10"
                                placeholder="Select date"
                                autocomplete="off">

                            @error('birthdate')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>


                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Gender*</label>

                            <div class="flex items-center gap-6 mt-1">

                                <!-- Male -->
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input required
                                        type="radio"
                                        name="gender"
                                        value="Male"
                                        @checked(old('gender') === 'Male')
                                        class="hover:border-brand-500 dark:hover:border-brand-500 mr-3 flex h-5 w-5 items-center justify-center rounded-full border-[1.25px] border-brand-500 bg-brand-500"
                                    >
                                    <span class="text-gray-700 dark:text-gray-300">Male</span>
                                </label>

                                <!-- Female -->
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input required
                                        type="radio"
                                        name="gender"
                                        value="Female"
                                        @checked(old('gender') === 'Female')
                                        class="hover:border-brand-500 dark:hover:border-brand-500 mr-3 flex h-5 w-5 items-center justify-center rounded-full border-[1.25px] border-brand-500 bg-brand-500"
                                    >
                                    <span class="text-gray-700 dark:text-gray-300">Female</span>
                                </label>

                            </div>

                            @error('gender')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">
                                Marital Status*
                            </label>

                            <select
                                name="marital_status" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                                <option value="" disabled selected>Select status</option>
                                <option value="Single" @selected(old('marital_status') === 'Single')>Single</option>
                                <option value="Married" @selected(old('marital_status') === 'Married')>Married</option>
                                <option value="Divorced" @selected(old('marital_status') === 'Divorced')>Divorced</option>
                                <option value="Widowed" @selected(old('marital_status') === 'Widowed')>Widowed</option>
                            </select>

                            @error('marital_status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Blood Type -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Blood Type</label>
                            <select name="blood_type"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="" selected disabled>Select blood type</option>
                                @foreach(['A','B','AB','O'] as $type)
                                    <option value="{{ $type }}" @selected(old('blood_type') === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('blood_type') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Religion -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Religion</label>
                            <select name="religion"
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500">
                                <option value="" selected disabled>Select religion</option>
                                @foreach(['Islam','Christian','Catholic','Hindu','Buddhist','Confucian','Other'] as $r)
                                    <option value="{{ $r }}" @selected(old('religion') === $r)>{{ $r }}</option>
                                @endforeach
                            </select>
                            @error('religion') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- NIK -->
                        <div x-data="{ nik: '{{ old('nik') }}' }">
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">NIK* (16 digits)</label>

                            <input required
                                type="text"
                                x-model="nik"
                                x-on:input="
                                    // Hanya angka
                                    nik = nik.replace(/[^0-9]/g, '');

                                    // Maksimal 16 digit
                                    if (nik.length > 16) nik = nik.slice(0, 16);

                                    // Format menjadi 4-4-4-4
                                    nik = nik.replace(/(.{4})/g, '$1 ').trim();
                                "
                                name="nik_display"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                placeholder="0000 0000 0000 0000"
                                inputmode="numeric"
                            >

                            <!-- Hidden input untuk dikirim ke server tanpa spasi -->
                            <input type="hidden" name="nik"
                                :value="nik.replace(/\s/g, '')">

                            @error('nik')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        <!-- Passport number -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Passport Number</label>
                            <input type="text" name="passport_number" value="{{ old('passport_number') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                placeholder="Enter passport number">
                            @error('passport_number') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Passport Expiry -->
                        <div x-data
                            x-init="flatpickr($refs.passport_expiry, { dateFormat:'Y-m-d', allowInput:true })"
                            class="relative">

                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">
                                Passport Expiry Date
                            </label>

                            <!-- ICON CALENDAR -->
                            <span class="absolute right-3 top-9 text-gray-500 dark:text-gray-400 cursor-pointer"
                                @click="$refs.passport_expiry._flatpickr.open()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </span>

                            <!-- INPUT DATE -->
                            <input type="text"
                                x-ref="passport_expiry"
                                name="passport_expiry_date"
                                value="{{ old('passport_expiry_date') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                        dark:bg-gray-800 dark:text-gray-200 px-3 py-2 pr-10"
                                placeholder="Select date"
                                autocomplete="off">

                            @error('passport_expiry_date')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Postal Code -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Postal Code*</label>
                            <input required type="text" maxlength="10" name="postal_code" value="{{ old('postal_code') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                placeholder="Postal Code">
                            @error('postal_code') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div x-data="{
                            same: false,
                            citizen: '{{ old('citizen_address') }}',
                            residential: '{{ old('residential_address') }}',
                        }"
                        x-init="$watch('same', value => {
                            if (value) residential = citizen;
                        })"
                        class="grid grid-cols-1 md:grid-cols-1 gap-4 mt-2">

                        <!-- Citizen Address -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">
                                Citizen Address* (KTP Address)
                            </label>
                            <textarea required x-model="citizen"
                                    @input="if (same) residential = citizen"
                                    name="citizen_address" rows="2"
                                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                    placeholder="Enter KTP address">{{ old('citizen_address') }}</textarea>
                            @error('citizen_address')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Checkbox -->
                        <div class="flex items-center gap-2 mt-1">
                            <input name="same_address" type="checkbox" id="same_address" x-model="same"
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                            <label for="same_address" class="text-sm dark:text-gray-300">
                                Use as residential address
                            </label>
                        </div>

                        <!-- Residential Address -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">
                                Residential Address
                            </label>
                            <textarea x-model="residential"
                                    :disabled="same"
                                    name="residential_address" rows="2"
                                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            dark:bg-gray-800 dark:text-gray-200 px-3 py-2
                                            disabled:bg-gray-200 disabled:dark:bg-gray-700 disabled:cursor-not-allowed"
                                    placeholder="Enter residential address"></textarea>

                            @error('residential_address')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ==================================== -->
                <!--  STEP 2 — EMPLOYMENT INFORMATION     -->
                <!-- ==================================== -->
                <div x-show="step === 2" data-step="2" x-transition>
                    <h2 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">
                        Employment Data
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">

                        <!-- Employee ID -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Employee ID*</label>
                            <input required type="text" name="employee_id" value="{{ old('employee_id') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                placeholder="Enter Employee ID">
                            @error('employee_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">

                        <!-- Employment Status -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Employment Status*</label>
                            <select required name="employment_status"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select status</option>
                                <option value="Permanent" {{ old('employment_status') == 'Permanent' ? 'selected' : '' }}>Permanent</option>
                                <option value="Contract" {{ old('employment_status') == 'Contract' ? 'selected' : '' }}>Contract</option>
                                <option value="Probation" {{ old('employment_status') == 'Probation' ? 'selected' : '' }}>Probation</option>
                                <option value="Intern" {{ old('employment_status') == 'Intern' ? 'selected' : '' }}>Intern</option>
                            </select>
                            @error('employment_status') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <div x-data
                            x-init="flatpickr($refs.join_date, { dateFormat:'Y-m-d', allowInput:true })"
                            class="relative">

                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">
                                Join Date*
                            </label>

                            <!-- ICON CALENDAR -->
                            <span class="absolute right-3 top-9 text-gray-500 dark:text-gray-400 cursor-pointer"
                                @click="$refs.join_date._flatpickr.open()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </span>

                            <!-- INPUT DATE -->
                            <input type="text" required
                                x-ref="join_date"
                                name="join_date"
                                value="{{ old('join_date') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                        dark:bg-gray-800 dark:text-gray-200 px-3 py-2 pr-10"
                                placeholder="Select date"
                                autocomplete="off">

                            @error('join_date')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Organization -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Organization*</label>
                            <select required name="organization_id"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select organization</option>
                                @foreach ($organizations as $org)
                                    <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>
                                        {{ $org->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('organization_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Job Position -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Job Position*</label>
                            <select required name="job_position_id"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select position</option>
                                @foreach ($job_positions as $pos)
                                    <option value="{{ $pos->id }}" {{ old('job_position_id') == $pos->id ? 'selected' : '' }}>
                                        {{ $pos->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('job_position_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Job Level -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Job Level*</label>
                            <select required name="job_level_id"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select level</option>
                                @foreach ($job_levels as $level)
                                    <option value="{{ $level->id }}" {{ old('job_level_id') == $level->id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('job_level_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Class -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Class*</label>
                            <select required name="class_id"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select class</option>
                                @foreach ($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ old('class_id') == $cls->id ? 'selected' : '' }}>
                                        {{ $cls->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Approval Line (Employee) -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Approval Line (Approver)</label>
                            <select name="approval_line_id"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select approver</option>
                                @foreach ($karyawans as $emp)
                                    <option value="{{ $emp->id }}" {{ old('approval_line_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('approval_line_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Manager -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Manager</label>
                            <select name="manager_id"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select manager</option>
                                @foreach ($karyawans as $emp)
                                    <option value="{{ $emp->id }}" {{ old('manager_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('manager_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>


                <!-- ==================================== -->
                <!--  STEP 3 — PAYROLL INFORMATION        -->
                <!-- ==================================== -->
                <div x-show="step === 3" data-step="3" x-transition>
                    <h2 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">
                        Payroll Information
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- Basic Salary -->
                        <div x-data="{
                                formatted: '{{ old('basic_salary') ? number_format(old('basic_salary'), 2, ',', '.') : '' }}',
                                formatRupiah(value) {
                                    value = value.replace(/[^0-9,]/g, '');
                                    let parts = value.split(',');
                                    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                                    if (parts[1]) parts[1] = parts[1].slice(0, 2); // Maks 2 desimal
                                    return parts.join(',');
                                }
                            }">

                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Basic Salary*</label>

                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>

                                <input required type="text"
                                    x-model="formatted"
                                    x-on:input="formatted = formatRupiah(formatted)"
                                    name="basic_salary_display"
                                    class="w-full pl-10 rounded-lg border border-gray-300 dark:border-gray-700
                                        dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                    placeholder="0">
                            </div>

                            <!-- Hidden field untuk nilai angka murni -->
                            <input required type="hidden" name="basic_salary"
                                x-bind:value="formatted.replace(/\./g, '').replace(',', '.')">

                            @error('basic_salary')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Salary Type -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Salary Type</label>
                            <select name="salary_type"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select type</option>
                                <option value="Monthly" {{ old('salary_type') == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="Daily" {{ old('salary_type') == 'Daily' ? 'selected' : '' }}>Daily</option>
                                <option value="Hourly" {{ old('salary_type') == 'Hourly' ? 'selected' : '' }}>Hourly</option>
                            </select>
                            @error('salary_type') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Bank Name -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Bank Name*</label>
                            <select required name="bank_name"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                                <option value="">Select bank</option>
                                <option value="BCA" {{ old('bank_name') == 'BCA' ? 'selected' : '' }}>BCA</option>
                                <option value="BNI" {{ old('bank_name') == 'BNI' ? 'selected' : '' }}>BNI</option>
                                <option value="BRI" {{ old('bank_name') == 'BRI' ? 'selected' : '' }}>BRI</option>
                                <option value="Mandiri" {{ old('bank_name') == 'Mandiri' ? 'selected' : '' }}>Mandiri</option>
                                <option value="CIMB Niaga" {{ old('bank_name') == 'CIMB Niaga' ? 'selected' : '' }}>CIMB Niaga</option>
                                <option value="BTN" {{ old('bank_name') == 'BTN' ? 'selected' : '' }}>BTN</option>
                            </select>
                            @error('bank_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Account Number -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Bank Account Number*</label>
                            <input required type="text" name="account_number" maxlength="20"
                                oninput="this.value = this.value.replace(/[^0-9]/g,'')"
                                value="{{ old('account_number') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                placeholder="Enter bank account number">
                            @error('account_number') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Account Holder Name -->
                        <div>
                            <label class="block text-sm font-medium dark:text-gray-300 mb-1">Account Holder Name*</label>
                            <input required type="text" name="holder_name" value="{{ old('holder_name') }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    dark:bg-gray-800 dark:text-gray-200 px-3 py-2"
                                placeholder="Enter account holder name">
                            @error('holder_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                    </div>
                </div>


                <!-- ==================================== -->
                <!--  STEP 4 — INVITE ACCESS + ACCOUNT    -->
                <!-- ==================================== -->
                <div x-show="step === 4" data-step="4" x-transition class="text-center">
                    <!-- Image Email / Illustration -->
                    <img src="/assets/images/mail_7286218.png"
                        alt="Invite Email"
                        class="mx-auto mb-4 w-28 h-28 object-contain">

                    <h2 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">
                        Invite Employee to Artendance
                    </h2>
                </div>


                <!-- Navigation Buttons -->
                <div class="flex justify-between mt-10">
                    <button
                        type="button"
                        x-show="step > 1"
                        @click="step--"
                        class="px-4 py-2 rounded-md bg-gray-200 dark:bg-gray-700 dark:text-gray-200">
                        Back
                    </button>

                    <button
                        type="button"
                        x-show="step < 4"
                        @click="
                            if (validateStep(step)) step++;
                        "
                        class="ml-auto px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700"
                    >
                        Next
                    </button>


                    <button type="submit"
                        x-show="step === 4"
                        class="ml-auto px-6 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">
                        Submit
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
<script>
function validateStep(step) {
    let valid = true;

    // pilih semua input pada step aktif
    document.querySelectorAll(`[data-step="${step}"] [required]`).forEach(input => {

        // clear error sebelumnya
        input.classList.remove("border-red-500");
        let errorElem = input.parentElement.querySelector(".input-error");
        if (errorElem) errorElem.remove();

        // cek valid or not
        if (!input.checkValidity()) {
            valid = false;
            input.classList.add("border-red-500");

            // tampilkan error
            let msg = document.createElement("p");
            msg.classList.add("text-red-500", "text-sm", "input-error");
            msg.innerText = input.validationMessage;
            input.parentElement.appendChild(msg);
        }
    });

    return valid;
}
</script>

</x-app-layout>

