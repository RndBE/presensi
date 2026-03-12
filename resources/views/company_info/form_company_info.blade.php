<x-modal name="company-info-modal" maxWidth="2xl" position="center" class="overflow-visible">
    <div class="p-6 space-y-5" x-data="companyInfoForm()" x-init="init()">

        {{-- Title --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                {{ $companyInfo ? 'Update Company Info' : 'Add Company Info' }}
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'company-info-modal' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Form --}}
        <form method="POST"
              action="{{ $companyInfo
                    ? route('company_info.update', $companyInfo->id)
                    : route('company_info.store') }}"
              @submit="loading = true">

            @csrf
            @if($companyInfo)
                @method('PUT')
            @endif

            <input type="hidden" name="province_name" x-model="provinceName">
            <input type="hidden" name="city_name" x-model="cityName">


            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

                {{-- Company Name --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Company Name</label>
                    <input type="text" name="company_name"
                           value="{{ old('company_name', $companyInfo->company_name ?? '') }}"
                           class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('company_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Company Phone Number</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $companyInfo->phone ?? '') }}"
                           class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email', $companyInfo->email ?? '') }}"
                           class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Address</label>

                    <textarea name="address"
                        class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200"
                        rows="3">{{ old('address', $companyInfo->address ?? '') }}</textarea>

                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Province --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Province</label>
                    <select id="provinceSelect" name="province" x-model="selectedProvince" @change="fetchCities" >
                        <option value="">Select Province</option>
                        <template x-for="province in provinces" :key="province.code">
                            <option :value="province.code" x-text="province.value"></option>
                        </template>
                    </select>
                    @error('province')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- City --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">City</label>
                    <select id="citySelect" name="city" x-model="selectedCity" >
                        <option value="">Select City</option>
                        <template x-for="city in cities" :key="city.code">
                            <option :value="city.value" x-text="city.value"></option>
                        </template>
                    </select>
                    @error('city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Industry --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Industry</label>
                    <select id="industrySelect" name="industry">
                        <option value="">Select Industry</option>
                        @foreach($industries as $industry)
                            <option value="{{ $industry['Industry'] }}"
                                {{ old('industry', $companyInfo->industry ?? '') === $industry['Industry'] ? 'selected' : '' }}>
                                {{ $industry['Industry'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('industry')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company Size --}}
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Company Size</label>

                    <select id="companySizeSelect" name="company_size">
                        <option value="">Select Company Size</option>

                        @php
                            $sizes = [
                                '1-10 karyawan',
                                '11-50 karyawan',
                                '51-200 karyawan',
                                '201-500 karyawan',
                                '501-1000 karyawan',
                                'Lebih dari 1000 karyawan',
                            ];
                        @endphp

                        @foreach($sizes as $size)
                            <option value="{{ $size }}"
                                {{ old('company_size', $companyInfo->company_size ?? '') == $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>

                    @error('company_size')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Buttons --}}
            <div class="flex justify-end mt-18 gap-2 pt-6">
                <button type="button"
                        @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'company-info-modal' }))"
                        class="px-4 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300">
                    Cancel
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                    {{ $companyInfo ? 'Update' : 'Save' }}
                </button>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new TomSelect('#industrySelect', {
                create: false, // user tidak bisa menambah opsi baru
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            new TomSelect('#companySizeSelect', {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
        });
    </script>


    <script>
        function companyInfoForm() {
            return {
                provinces: [],
                cities: [],

                // simpan ID dari database (province_id, city_id)
                selectedProvince: '{{ old('province', $companyInfo->province_id ?? '') }}',
                selectedCity: '{{ old('city', $companyInfo->city_id ?? '') }}',

                // simpan NAMA dari database
                provinceName: '{{ old('province_name', $companyInfo->province_name ?? '') }}',
                cityName: '{{ old('city_name', $companyInfo->city_name ?? '') }}',

                provinceSelect: null,
                citySelect: null,

                init() {
                    // Inisialisasi TomSelect
                    this.provinceSelect = new TomSelect('#provinceSelect', {
                        create: false,
                        onChange: (value) => {
                            this.selectedProvince = value;
                            this.updateProvinceName();
                            this.fetchCities();
                        }
                    });

                    this.citySelect = new TomSelect('#citySelect', {
                        create: false,
                        onChange: (value) => {
                            this.selectedCity = value;
                            this.updateCityName();
                        }
                    });

                    this.fetchProvinces();

                    if (this.selectedProvince) {
                        this.fetchCities();
                    }
                },

                // ==========================
                // PROVINSI
                // ==========================
                fetchProvinces() {
                    fetch('/company-info/api/provinces')
                        .then(res => res.json())
                        .then(res => {
                            this.provinces = res.data ?? [];

                            this.provinceSelect.clearOptions();

                            this.provinces.forEach(p => {
                                this.provinceSelect.addOption({ value: p.code, text: p.value });
                            });

                            if (this.selectedProvince) {
                                this.provinceSelect.setValue(this.selectedProvince);
                                this.updateProvinceName();
                            }
                        });
                },

                updateProvinceName() {
                    const selected = this.provinces.find(p => p.code == this.selectedProvince);
                    this.provinceName = selected ? selected.value : '';
                },

                // ==========================
                // CITY
                // ==========================
                fetchCities() {
                    this.cities = [];
                    this.citySelect.clearOptions();

                    if (!this.selectedProvince) return;

                    fetch(`/company-info/api/provinces/${this.selectedProvince}/cities`)
                        .then(res => res.json())
                        .then(res => {
                            this.cities = res.data ?? [];

                            this.citySelect.clearOptions();

                            this.cities.forEach(c => {
                                this.citySelect.addOption({ value: c.value, text: c.value });
                            });

                            if (this.selectedCity) {
                                this.citySelect.setValue(this.selectedCity);
                                this.updateCityName();
                            }
                        });
                },

                updateCityName() {
                    const selected = this.cities.find(c => c.value == this.selectedCity);
                    this.cityName = selected ? selected.value : '';
                },
            };
        }
    </script>


</x-modal>
