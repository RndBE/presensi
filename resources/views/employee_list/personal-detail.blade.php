<x-app-layout :title="'Personal Data'">
    <x-slot name="childSidebar">
        <x-child-sidebar :karyawan="$karyawan" />
    </x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

        <!-- ========================= PERSONAL DATA ========================= -->
        <div x-data="{ editPersonal: false }" class="grid grid-cols-1 lg:grid-cols-12 gap-4 mt-6">

            <!-- Title + Description -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-semibold mb-1 text-gray-800 dark:text-gray-100">Personal Data</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Your email address is your identity on the system.
                </p>
            </div>

            <!-- VIEW MODE (DEFAULT) -->
            <div class="lg:col-span-7" x-show="!editPersonal">
                <ul class="space-y-1">

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Full name</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->name ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Phone number</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->phone_number ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Email</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->email ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Place of birth</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->place_of_birth ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Birthdate</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->birthdate ? \Carbon\Carbon::parse($karyawan->birthdate)->format('d M Y') : '-' }}

                            @php $age = $karyawan->birthdate ? \Carbon\Carbon::parse($karyawan->birthdate)->age : null; @endphp

                            @if ($age !== null)
                                <span class="px-2 py-0.5 text-xs bg-gray-100 dark:bg-gray-700 rounded-full">
                                    {{ $age }} years old
                                </span>
                            @endif
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Gender</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->gender ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Marital status</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->marital_status ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Blood type</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->blood_type ?? '-' }}
                        </div>
                    </li>

                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Religion</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->religion ?? '-' }}
                        </div>
                    </li>

                </ul>
            </div>

            <!-- EDIT MODE (FORM) -->
            <div class="lg:col-span-7" x-show="editPersonal" x-transition>
                <form method="POST" action="{{ route('employee.updatePersonal', $karyawan->id) }}" class="space-y-1">
                    @csrf
                    @method('PUT')

                    {{-- Full Name --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Full name</label>
                        <div class="flex-1">
                            <input type="text" name="name" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('name', $karyawan->name) }}">
                        </div>
                    </div>

                    {{-- Phone Number --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Phone number</label>
                        <div class="flex-1">
                            <input type="text" name="phone_number" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('phone_number', $karyawan->phone_number) }}">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <div class="flex-1">
                            <input type="email" name="email" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('email', $karyawan->email) }}">
                        </div>
                    </div>

                    {{-- Place of Birth --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Place of birth</label>
                        <div class="flex-1">
                            <input type="text" name="place_of_birth" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('place_of_birth', $karyawan->place_of_birth) }}">
                        </div>
                    </div>

                    {{-- Birthdate --}}
                    <div class="py-2 flex items-start relative">
                        <!-- LABEL -->
                        <label class="w-40 pt-2 font-medium text-gray-700 dark:text-gray-300">
                            Birthdate
                        </label>

                        <!-- INPUT + FLATPICKR -->
                        <div class="flex-1 relative"
                            x-data
                            x-init="flatpickr($refs.birthdate, { dateFormat:'Y-m-d', allowInput:true })">

                            <input
                                type="text"
                                name="birthdate"
                                x-ref="birthdate" required
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                    focus:ring-2 focus:ring-blue-500"
                                value="{{ old('birthdate', $karyawan->birthdate) }}"
                            >

                            <!-- ICON TRIGGER -->
                            <span class="absolute right-3 top-2.5 text-gray-500 dark:text-gray-400 cursor-pointer"
                                @click="$refs.birthdate._flatpickr.open()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </span>
                        </div>
                    </div>


                    {{-- Gender (Radio Button) --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Gender</label>
                        <div class="flex-1 flex items-center gap-6">

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="gender" value="Male" required
                                    class="hover:border-brand-500 dark:hover:border-brand-500 mr-3 flex h-5 w-5 items-center justify-center rounded-full border-[1.25px] border-brand-500 bg-brand-500"
                                    {{ $karyawan->gender === 'Male' ? 'checked' : '' }}>
                                <span class="text-gray-700 dark:text-gray-300">Male</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="gender" value="Female" required
                                    class="hover:border-brand-500 dark:hover:border-brand-500 mr-3 flex h-5 w-5 items-center justify-center rounded-full border-[1.25px] border-brand-500 bg-brand-500"
                                    {{ $karyawan->gender === 'Female' ? 'checked' : '' }}>
                                <span class="text-gray-700 dark:text-gray-300">Female</span>
                            </label>

                        </div>
                    </div>

                    {{-- Marital Status --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Marital status</label>
                        <div class="flex-1">
                            <select name="marital_status" required
                                    class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500">
                                <option value="">-</option>
                                <option value="Single" {{ $karyawan->marital_status === 'Single' ? 'selected' : '' }}>Single</option>
                                <option value="Married" {{ $karyawan->marital_status === 'Married' ? 'selected' : '' }}>Married</option>
                                <option value="Divorced" {{ $karyawan->marital_status === 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="Widowed" {{ $karyawan->marital_status === 'Widowed' ? 'selected' : '' }}>Widowed</option>
                            </select>
                        </div>
                    </div>

                    {{-- Blood Type --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Blood type</label>
                        <div class="flex-1">
                            <select name="blood_type"
                                    class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500">
                                <option value="">-</option>
                                @foreach(['A','B','AB','O'] as $blood)
                                    <option value="{{ $blood }}" {{ $karyawan->blood_type === $blood ? 'selected' : '' }}>
                                        {{ $blood }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Religion --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Religion</label>
                        <div class="flex-1">
                            <select name="religion"
                                    class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500">
                                <option value="">-</option>
                                @foreach(['Islam','Christian','Catholic','Hindu','Buddha','Konghucu','Other'] as $rel)
                                    <option value="{{ $rel }}" {{ $karyawan->religion === $rel ? 'selected' : '' }}>
                                        {{ $rel }}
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
                            @click="editPersonal = false"
                            class="text-gray-800 dark:text-gray-100 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>


            <!-- Edit Button -->
            <div class="lg:col-span-2 flex items-start" x-show="!editPersonal">
                <button
                    @click="editPersonal = true"
                    class="text-gray-800 dark:text-gray-100 px-4 py-2 text-sm rounded-lg border border-gray-300 hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">
                    Edit
                </button>
            </div>

        </div>


        <div class="border-b border-gray-200 dark:border-gray-700 my-6"></div>

        <!-- ========================= IDENTITY & ADDRESS ========================= -->
        <div x-data="{ editIdentity: {{ $errors->any() ? 'true' : 'false' }} }" class="grid grid-cols-1 lg:grid-cols-12 gap-4 pb-8">
            <!-- Title -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-semibold mb-1 text-gray-800 dark:text-gray-100">
                    Identity & Address
                </h3>
            </div>

            <!-- =================== VIEW MODE =================== -->
            <div class="lg:col-span-7" x-show="!editIdentity">
                <ul class="space-y-1">

                    @php
                        function formatNik($nik) {
                            if (!$nik) return '-';
                            $digits = preg_replace('/\D/', '', $nik);
                            return trim(chunk_split($digits, 4, ' '));
                        }

                        $rows = [
                            'NIK' => formatNik($karyawan->nik),
                            'Passport number' => $karyawan->passport_number,
                            'Passport expiry' => $karyawan->passport_expiry_date,
                            'Postal code' => $karyawan->postal_code,
                            'Citizen ID address' => $karyawan->citizen_address,
                            'Residential address' => $karyawan->residential_address,
                        ];
                    @endphp

                    @foreach ($rows as $label => $value)
                    <li class="py-2 flex">
                        <div class="flex items-center">
                            <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">
                                {{ $label }}
                            </div>
                            <div class="flex-1 text-gray-800 dark:text-gray-100">
                                {{ $value ?? '-' }}
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Edit Button -->
            <div class="lg:col-span-2 flex items-start" x-show="!editIdentity">
                <button @click="editIdentity = true"
                    class="text-gray-800 dark:text-gray-100 px-4 py-2 text-sm rounded-lg border border-gray-300 hover:bg-gray-100
                        dark:border-gray-700 dark:hover:bg-gray-700">
                    Edit
                </button>
            </div>

            <!-- =================== EDIT MODE =================== -->
            <div class="lg:col-span-7" x-show="editIdentity" x-cloak>
                <form method="POST" action="{{ route('employee.updateIdentity', $karyawan->id) }}" class="space-y-1">

                    @csrf
                    @method('PUT')

                    <!-- NIK -->
                    <div class="py-2 flex">
                        <div class="w-40 font-medium text-gray-700 dark:text-gray-300">NIK</div>

                        <div class="flex-1"
                            x-data="{
                                raw: '{{ old('nik', $karyawan->nik) }}',
                                formatNik(d) {
                                    d = d.replace(/\D/g, '').substring(0,16);
                                    return d.replace(/(.{4})/g, '$1 ').trim();
                                }
                            }">

                            <!-- Visible input (formatted) -->
                            <input type="text" name="nik_display"
                                x-on:input="
                                    raw = $event.target.value.replace(/\D/g, '').substring(0,16);
                                    $event.target.value = formatNik(raw);
                                "
                                x-init="$el.value = formatNik(raw)"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-100
                                    focus:ring-2 focus:ring-blue-500"
                                maxlength="19"
                            >

                            <!-- Hidden input for raw digits -->
                            <input type="hidden" name="nik" :value="raw">

                            <!-- Error message -->
                            @error('nik')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Passport number -->
                    <div class="py-2 flex">
                        <div class="w-40 font-medium text-gray-700 dark:text-gray-300">Passport number</div>
                        <div class="flex-1">
                            <input type="text" name="passport_number"
                                value="{{ old('passport_number', $karyawan->passport_number) }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-100
                                    focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Passport expiry -->
                    <div class="py-2 flex" x-data x-init="flatpickr($refs.passport_expiry, { dateFormat:'Y-m-d', allowInput:true })">
                        <div class="w-40 font-medium text-gray-700 dark:text-gray-300">Passport expiry</div>
                        <div class="flex-1 relative">
                            <input x-ref="passport_expiry" type="text" name="passport_expiry_date"
                                value="{{ old('passport_expiry_date', $karyawan->passport_expiry_date) }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-100
                                    focus:ring-2 focus:ring-blue-500">

                            <span class="absolute right-3 top-2.5 text-gray-500 dark:text-gray-400 cursor-pointer"
                                @click="$refs.birthdate._flatpickr.open()">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Postal code -->
                    <div class="py-2 flex">
                        <div class="w-40 font-medium text-gray-700 dark:text-gray-300">Postal code</div>
                        <div class="flex-1">
                            <input type="text" name="postal_code" required
                                value="{{ old('postal_code', $karyawan->postal_code) }}"
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                    bg-white dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-100
                                    focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div x-data="{
                            citizen: `{{ old('citizen_address', $karyawan->citizen_address) }}`,
                            residential: `{{ old('residential_address', $karyawan->residential_address) }}`,

                            // FIXED LOGIC
                            same: {{ old('same_address')
                                    ? 'true'
                                    : ($karyawan->residential_address == $karyawan->citizen_address ? 'true' : 'false')
                                }},

                            sync() {
                                if (this.same) {
                                    this.residential = this.citizen;
                                }
                            }
                        }" x-init="sync()">
                        <div class="py-2 flex">

                            <div class="w-40 font-medium text-gray-700 dark:text-gray-300 pt-1">
                                Citizen ID address
                            </div>

                            <div class="flex-1 space-y-2">

                                <!-- Citizen Address -->
                                <textarea name="citizen_address"
                                    required
                                    x-model="citizen"
                                    @input="sync()"
                                    rows="2"
                                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                        bg-white dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-100
                                        focus:ring-2 focus:ring-blue-500"
                                ></textarea>
                            </div>
                        </div>
                        <div class="py-2 flex">
                            <div class="w-40 font-medium text-gray-700 dark:text-gray-300 pt-1">

                            </div>
                            <div class="flex-1 space-y-2">
                                <!-- Checkbox -->
                                <div class="flex items-center gap-2">
                                    <input type="checkbox"
                                        name="same_address"
                                        id="same_address"
                                        x-model="same"
                                        @change="sync()"
                                        class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                                    <label for="same_address" class="text-sm dark:text-gray-300">
                                        Use as residential address
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="py-2 flex">
                            <div class="w-40 font-medium text-gray-700 dark:text-gray-300 pt-1">
                                Residential address
                            </div>
                            <div class="flex-1 space-y-2">
                                <!-- Residential Address -->
                                <textarea name="residential_address"
                                    x-model="residential"
                                    :disabled="same"
                                    rows="2"
                                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                        bg-white dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-100
                                        focus:ring-2 focus:ring-blue-500
                                        disabled:bg-gray-200 disabled:dark:bg-gray-700 disabled:cursor-not-allowed"
                                ></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Citizen & Residential Address WITH CHECKBOX -->




                    <!-- Action buttons -->
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="submit"
                                class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            Save
                        </button>

                        <button type="button" @click="editIdentity = false"
                                class="text-gray-800 dark:text-gray-100 px-4 py-2 rounded-lg border border-gray-300
                                    hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>
        </div>


    </div>
</x-app-layout>
