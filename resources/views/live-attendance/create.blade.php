<x-app-layout :title="'Create location setting'">

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
            Create Location Setting
        </h1>
    </div>

    <div x-data="locationManager()" x-init="initMap()"
        class="border border-gray-200 dark:border-gray-700 rounded-xl p-6
                bg-white dark:bg-gray-800 shadow-sm">

        <form method="POST" action="{{ route('live_attendance.store') }}">
            @csrf
            <!-- ========================== -->
            <!--        BAGIAN 1           -->
            <!-- ========================== -->
            <div class="mb-6 p-5 border rounded-xl bg-gray-50 dark:bg-gray-900 dark:border-gray-700">

                <!-- Location Name -->
                <div class="mb-4">
                    <label class="text-sm font-medium dark:text-gray-300">Location Name*</label>
                    <input type="text" name="location_name" required
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                           dark:bg-gray-800 dark:text-gray-200 px-3 py-2">
                </div>

                <!-- GPS Setting -->
                <div class="mb-2">
                    <label class="text-sm font-medium dark:text-gray-300">GPS Setting*</label>

                    <div class="flex gap-6 mt-1">
                        <!-- Flexible -->
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="gps_setting" value="Flexible"
                                x-model="gps" class="h-5 w-5 text-blue-600" required>
                            <span class="text-gray-700 dark:text-gray-300">Flexible</span>
                        </label>

                        <!-- Set Location -->
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="gps_setting" value="Set location"
                                x-model="gps" class="h-5 w-5 text-blue-600" required>
                            <span class="text-gray-700 dark:text-gray-300">Set location</span>
                        </label>
                    </div>
                </div>
            </div>


            <!-- ========================== -->
            <!--        BAGIAN 2           -->
            <!-- ========================== -->
            <div class="mb-6 p-5 border rounded-xl bg-gray-50 dark:bg-gray-900 dark:border-gray-700">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-2">Locations</h3>
                <!-- Add Location Button (hanya Set Location) -->
                <div x-show="gps === 'Set location'" class="mb-4">
                    <button type="button"
                        @click="openModal = true; resetForm();"
                        class="text-theme-sm shadow-theme-xs inline-flex h-10 items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                        Add Location
                    </button>
                </div>

                <!-- TABLE OF LOCATIONS -->
                <div x-show="gps === 'Set location' && locations.length > 0" class="overflow-x-auto overflow-y-hidden border border-gray-200 dark:border-gray-700 rounded-xl">


                    <table class="min-w-max w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900/40">
                            <tr>
                                <th class="px-4 py-3 text-gray-900 dark:text-gray-100">Name</th>
                                <th class="px-4 py-3 text-gray-900 dark:text-gray-100">Address</th>
                                <th class="px-4 py-3 text-gray-900 dark:text-gray-100">Radius</th>
                                <th class="px-3 py-2 text-gray-900 dark:text-gray-100 text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <template x-for="(loc, index) in locations" :key="index">
                                <tr  class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">

                                    <td class="px-4 py-3 text-gray-900 dark:text-gray-100" x-text="loc.name"></td>

                                    <!-- Address with More Info -->
                                    <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                                        <div x-text="loc.address"></div>

                                        <!-- View More -->
                                        <button type="button"
                                                @click="loc.showMore = !loc.showMore"
                                                class="text-blue-600 dark:text-blue-400 text-xs underline">
                                            View more
                                        </button>

                                        <div x-show="loc.showMore" x-transition
                                            class="mt-2 text-xs bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">
                                            <div><strong>Latitude:</strong> <span x-text="loc.lat"></span></div>
                                            <div><strong>Longitude:</strong> <span x-text="loc.lng"></span></div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-900 dark:text-gray-100" x-text="loc.radius + ' m'"></td>

                                    <td class="px-3 py-2 text-center">
                                        <button type="button"
                                                @click="removeLocation(index)"
                                                class="text-red-600 text-sm hover:underline">
                                            <svg class="cursor-pointer hover:fill-error-500 dark:hover:fill-error-500 fill-gray-700 dark:fill-gray-400" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.54142 3.7915C6.54142 2.54886 7.54878 1.5415 8.79142 1.5415H11.2081C12.4507 1.5415 13.4581 2.54886 13.4581 3.7915V4.0415H15.6252H16.666C17.0802 4.0415 17.416 4.37729 17.416 4.7915C17.416 5.20572 17.0802 5.5415 16.666 5.5415H16.3752V8.24638V13.2464V16.2082C16.3752 17.4508 15.3678 18.4582 14.1252 18.4582H5.87516C4.63252 18.4582 3.62516 17.4508 3.62516 16.2082V13.2464V8.24638V5.5415H3.3335C2.91928 5.5415 2.5835 5.20572 2.5835 4.7915C2.5835 4.37729 2.91928 4.0415 3.3335 4.0415H4.37516H6.54142V3.7915ZM14.8752 13.2464V8.24638V5.5415H13.4581H12.7081H7.29142H6.54142H5.12516V8.24638V13.2464V16.2082C5.12516 16.6224 5.46095 16.9582 5.87516 16.9582H14.1252C14.5394 16.9582 14.8752 16.6224 14.8752 16.2082V13.2464ZM8.04142 4.0415H11.9581V3.7915C11.9581 3.37729 11.6223 3.0415 11.2081 3.0415H8.79142C8.37721 3.0415 8.04142 3.37729 8.04142 3.7915V4.0415ZM8.3335 7.99984C8.74771 7.99984 9.0835 8.33562 9.0835 8.74984V13.7498C9.0835 14.1641 8.74771 14.4998 8.3335 14.4998C7.91928 14.4998 7.5835 14.1641 7.5835 13.7498V8.74984C7.5835 8.33562 7.91928 7.99984 8.3335 7.99984ZM12.4168 8.74984C12.4168 8.33562 12.081 7.99984 11.6668 7.99984C11.2526 7.99984 10.9168 8.33562 10.9168 8.74984V13.7498C10.9168 14.1641 11.2526 14.4998 11.6668 14.4998C12.081 14.4998 12.4168 14.1641 12.4168 13.7498V8.74984Z" fill=""></path>
                                            </svg>
                                        </button>
                                    </td>

                                    <!-- Backend Hidden Inputs -->
                                    <input type="hidden" :name="`locations[${index}][name]`" :value="loc.name">
                                    <input type="hidden" :name="`locations[${index}][address]`" :value="loc.address">
                                    <input type="hidden" :name="`locations[${index}][lat]`" :value="loc.lat">
                                    <input type="hidden" :name="`locations[${index}][lng]`" :value="loc.lng">
                                    <input type="hidden" :name="`locations[${index}][radius]`" :value="loc.radius">
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>


            <!-- ========================== -->
            <!--        BAGIAN 3           -->
            <!-- ========================== -->
            <div class="mb-6 p-5 border rounded-xl bg-gray-50 dark:bg-gray-900 dark:border-gray-700">

                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-200">Assigned Employees</h3>

                    <button type="button"
                        @click="openAssignSidebar()"
                        class="text-theme-sm shadow-theme-xs inline-flex h-10 items-center gap-2 rounded-lg
                            border border-gray-300 bg-white px-4 py-2.5 font-medium text-gray-700
                            hover:bg-gray-50 hover:text-gray-800
                            dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300
                            dark:hover:bg-white/10 dark:hover:text-gray-100">
                        Assign Employees
                    </button>
                </div>

                <!-- TABLE -->
                <template x-if="selectedEmployees.length > 0">
                    <div class="overflow-x-auto border rounded-lg dark:border-gray-700 mt-3">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                                <tr>
                                    <th class="px-3 py-2 text-left">Employee ID</th>
                                    <th class="px-3 py-2 text-left">Name</th>
                                    <th class="px-3 py-2 text-center">Remove</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y dark:divide-gray-700">
                                <template x-for="(emp, index) in selectedEmployees" :key="emp.id">
                                    <tr class="bg-white dark:bg-gray-900">

                                        <td class="px-3 py-2 text-gray-800 dark:text-gray-200"
                                            x-text="emp.employee_id"></td>

                                        <td class="px-3 py-2 text-gray-800 dark:text-gray-200"
                                            x-text="emp.name"></td>

                                        <td class="px-3 py-2 text-center">
                                            <button type="button"
                                                @click="removeSelected(index)"
                                                class="text-red-600 dark:text-red-400 text-sm hover:underline">
                                                Remove
                                            </button>
                                        </td>

                                        <!-- hidden input -->
                                        <input type="hidden" :name="`assigned_employees[${index}]`" :value="emp.id">
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>

                <!-- EMPTY STATE -->
                <template x-if="selectedEmployees.length === 0">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-3">
                        No employees assigned yet.
                    </p>
                </template>

            </div>



            <!-- SUBMIT BUTTON -->
            <div class="flex justify-end mt-6">
                <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Submit All
                </button>
            </div>

        </form>

        <!-- ============================================
            LOCATION MODAL
        ============================================ -->
        <div x-show="openModal"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50"
            x-transition.opacity>

            <div class="bg-white dark:bg-gray-900 w-full max-w-lg rounded-xl shadow-xl p-6"
                @click.away="openModal = false">

                <h2 class="text-xl font-semibold mb-4 dark:text-gray-200">Add Location</h2>

                <!-- NAME -->
                <div class="mb-3">
                    <label class="text-sm font-medium dark:text-gray-300">Location Name</label>
                    <input required x-model="form.name" type="text"
                        class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-600
                                bg-gray-50 dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-200
                                focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <p x-show="errors.name" x-text="errors.name" class="text-red-500 text-xs mt-1"></p>
                </div>

                <!-- RADIUS -->
                <div class="mb-3">
                    <label class="text-sm font-medium dark:text-gray-300">Radius</label>
                    <div class="relative">
                        <button class="absolute top-1/2 right-0 inline-flex -translate-y-1/2 cursor-pointer items-center gap-1 border-l border-gray-200 py-3 pr-3 pl-3.5 text-sm font-medium text-gray-700 dark:border-gray-800 dark:text-gray-400">
                        <div >Meters</div>
                        </button>
                        <input required x-model="form.radius" type="number" class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-3 pr-[90px] pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        <p x-show="errors.radius" x-text="errors.radius" class="text-red-500 text-xs mt-1"></p>
                    </div>
                </div>

                <!-- SEARCH -->
                <div class="mb-3">
                    <label class="text-sm font-medium dark:text-gray-300">Search Location</label>
                    <input required id="searchInput" placeholder="Type address..."
                        class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-600
                                bg-gray-50 dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-200
                                focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p x-show="errors.location" x-text="errors.location" class="text-red-500 text-xs mt-1"></p>
                </div>

                <!-- MAP -->
                <div id="map"
                    class="w-full h-64 rounded-lg border border-gray-300 dark:border-gray-700 mb-4">
                </div>

                <!-- BUTTONS -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="openModal = false"
                        class="px-4 py-2 border rounded-lg dark:border-gray-600 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        Cancel
                    </button>

                    <button type="button" @click="saveLocation()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Save
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================
            ASSIGN EMPLOYEE SIDEBAR
        ============================================ -->
        <div x-show="openAssign"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm flex justify-end z-50"
            x-transition.opacity>

            <div class="w-full max-w-2xl h-full bg-white dark:bg-gray-900 shadow-xl p-6
                        transform transition-all duration-300 flex flex-col"
                :class="openAssign ? 'translate-x-0' : 'translate-x-full'">

                <!-- HEADER + COUNTS -->
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold dark:text-gray-200">
                        Assign Employees
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            ( <span x-text="selectedEmployees.length"></span> added )
                        </span>
                    </h2>

                    <button @click="openAssign = false"
                        class="text-gray-600 dark:text-gray-300 hover:text-black dark:hover:text-white">
                        ✕
                    </button>
                </div>

                <div class="flex flex-1 gap-4">

                    <!-- ===================== LEFT COLUMN (AVAILABLE) ===================== -->
                    <div class="w-1/2 border-r dark:border-gray-700 pr-3 pt-8">

                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-gray-700 dark:text-gray-300">
                                Available Employees
                                <span class="text-xs text-gray-500">
                                    ( <span x-text="filteredAvailable.length"></span> left )
                                </span>
                            </h3>

                            <!-- SELECT ALL -->
                            <button @click="selectAllAvailable()"
                                class="text-xs px-2 py-1 bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300 rounded-lg hover:opacity-80">
                                Select All
                            </button>
                        </div>

                        <!-- SEARCH -->
                        <input type="text" x-model="employeeSearch"
                            placeholder="Search..."
                            class="w-full mb-3 px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700
                                bg-gray-50 dark:bg-gray-800 text-gray-800 dark:text-gray-200">

                        <!-- LIST AVAILABLE -->
                        <div class="h-[70vh] overflow-y-auto space-y-1">
                            <template x-for="emp in filteredAvailable" :key="emp.id">
                                <div @click="addEmployee(emp)"
                                    class="p-2 rounded-lg cursor-pointer
                                        hover:bg-gray-100 dark:hover:bg-gray-700 transition">

                                    <div class="font-medium text-gray-900 dark:text-gray-100"
                                        x-text="emp.name"></div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400"
                                        x-text="emp.employee_id"></div>
                                </div>
                            </template>

                            <template x-if="filteredAvailable.length === 0">
                                <p class="text-xs text-gray-400 dark:text-gray-500">No results</p>
                            </template>
                        </div>
                    </div>

                    <!-- ===================== RIGHT COLUMN (SELECTED) ===================== -->
                    <div class="w-1/2 pl-3 pt-8">

                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-gray-700 dark:text-gray-300">
                                Selected Employees
                                <span class="text-xs text-gray-500">
                                    ( <span x-text="tempSelectedEmployees.length"></span> )
                                </span>
                            </h3>

                            <!-- REMOVE ALL -->
                            <button @click="removeAllTempSelected()"
                                class="text-xs px-2 py-1 bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 rounded-lg hover:opacity-80">
                                Remove All
                            </button>
                        </div>

                        <template x-if="tempSelectedEmployees.length === 0">
                            <p class="text-sm text-gray-500 dark:text-gray-400">No employee selected.</p>
                        </template>

                        <div class="h-[70vh] overflow-y-auto space-y-2">

                            <template x-for="(emp, index) in tempSelectedEmployees" :key="emp.id">
                                <div class="flex items-center justify-between bg-gray-100 dark:bg-gray-800
                                            px-3 py-2 rounded-lg">

                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-gray-100"
                                            x-text="emp.name"></div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400"
                                            x-text="emp.employee_id"></div>
                                    </div>

                                    <button @click="removeTempSelected(index)"
                                            class="text-red-600 dark:text-red-400 text-sm hover:underline">
                                        Remove
                                    </button>

                                    <input type="hidden" :name="`assigned_employees[${index}]`" :value="emp.id">
                                </div>
                            </template>

                        </div>
                    </div>
                </div>

                <!-- FOOTER BUTTONS -->
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="openAssign = false"
                        class="px-4 py-2 border rounded-lg dark:border-gray-600 dark:text-gray-200
                            hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        Cancel
                    </button>

                    <button type="button" @click="confirmAssign()"
                        class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                        Assign
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- ============================================
        JAVASCRIPT CONTROLLER
    ============================================ -->
    <script>
        function locationManager() {
            return {
                gps: "",
                openModal: false,
                openAssign: false,

                employeeSearch: "",

                // DATA KARYAWAN DARI BACKEND
                availableEmployees: [
                    @foreach($karyawans as $emp)
                        {
                            id: {{ $emp->id }},
                            employee_id: '{{ $emp->employmentInfo->employee_id ?? "-" }}',
                            name: '{{ $emp->name }}',
                        },
                    @endforeach
                ],

                // FINAL — masuk tabel setelah klik Assign
                selectedEmployees: [],

                // TEMPORARY — dipakai di sidebar sebelum klik Assign
                tempSelectedEmployees: [],

                // FILTER untuk sidebar kiri
                get filteredAvailable() {
                    return this.availableEmployees
                        .filter(emp =>
                            !this.tempSelectedEmployees.some(sel => sel.id === emp.id) &&
                            !this.selectedEmployees.some(sel => sel.id === emp.id)
                        )
                        .filter(emp =>
                            emp.name.toLowerCase().includes(this.employeeSearch.toLowerCase())
                        );
                },

                // Ketika sidebar dibuka ulang, reset temp list
                openAssignSidebar() {
                    this.tempSelectedEmployees = [...this.selectedEmployees];
                    this.openAssign = true;
                },

                // Tambah ke temp list (belum final)
                addEmployee(emp) {
                    if (!this.tempSelectedEmployees.some(e => e.id === emp.id)) {
                        this.tempSelectedEmployees.push(emp);
                    }
                },

                // Hapus dari temp list
                removeTempSelected(index) {
                    this.tempSelectedEmployees.splice(index, 1);
                },

                removeAllTempSelected() {
                    this.tempSelectedEmployees = [];
                },


                // SELECT ALL di sidebar
                selectAllAvailable() {
                    this.filteredAvailable.forEach(emp => {
                        if (!this.tempSelectedEmployees.some(e => e.id === emp.id)) {
                            this.tempSelectedEmployees.push(emp);
                        }
                    });
                },

                // FINALIZE — pindahkan ke selectedEmployees
                confirmAssign() {
                    if (this.tempSelectedEmployees.length === 0) {
                        alert("Please select at least one employee.");
                        return;
                    }

                    this.selectedEmployees = [...this.tempSelectedEmployees];
                    this.openAssign = false;
                },

                // REMOVE dari tabel utama
                removeSelected(index) {
                    this.selectedEmployees.splice(index, 1);
                },

                /* ======================================================
                MAP & LOCATION — TIDAK DIUBAH
                ====================================================== */

                locations: [],
                form: { name: "", radius: 100, lat: "", lng: "", address: "" },

                errors: { name: "", radius: "", location: "" },

                map: null,
                marker: null,
                autocomplete: null,

                resetForm() {
                    this.form = { name: "", radius: 100, lat: "", lng: "", address: "" };
                    this.errors = { name: "", radius: "", location: "" };
                },

                initMap() {
                    this.$nextTick(() => {
                        this.map = new google.maps.Map(document.getElementById("map"), {
                            center: { lat: -7.7956, lng: 110.3695 },
                            zoom: 13,
                        });

                        this.map.addListener("click", (e) => {
                            this.setMarker(e.latLng.lat(), e.latLng.lng());
                        });

                        const input = document.getElementById("searchInput");
                        this.autocomplete = new google.maps.places.Autocomplete(input, {
                            fields: ["geometry", "formatted_address", "name"],
                        });

                        this.autocomplete.addListener("place_changed", () => {
                            const place = this.autocomplete.getPlace();
                            if (!place.geometry) return;

                            const lat = place.geometry.location.lat();
                            const lng = place.geometry.location.lng();

                            this.form.address = place.formatted_address ?? place.name;
                            this.setMarker(lat, lng);

                            this.map.setCenter({ lat, lng });
                            this.map.setZoom(16);
                        });
                    });
                },

                setMarker(lat, lng) {
                    this.form.lat = lat;
                    this.form.lng = lng;
                    this.errors.location = "";

                    if (this.marker) this.marker.setMap(null);

                    this.marker = new google.maps.Marker({
                        position: { lat, lng },
                        map: this.map,
                    });
                },

                validateForm() {
                    let valid = true;

                    if (!this.form.name || this.form.name.trim() === "") {
                        this.errors.name = "Location name is required.";
                        valid = false;
                    } else {
                        this.errors.name = "";
                    }

                    if (!this.form.radius || this.form.radius <= 0) {
                        this.errors.radius = "Radius must be greater than zero.";
                        valid = false;
                    } else {
                        this.errors.radius = "";
                    }

                    if (!this.form.lat || !this.form.lng) {
                        this.errors.location = "Please search or pick a location on the map.";
                        valid = false;
                    } else {
                        this.errors.location = "";
                    }

                    return valid;
                },

                saveLocation() {
                    if (!this.validateForm()) return;

                    if (!this.form.address) this.form.address = "Unknown";

                    this.locations.push({ ...this.form, showMore: false });
                    this.openModal = false;
                },

                removeLocation(index) {
                    this.locations.splice(index, 1);
                }
            };
        }
    </script>


</x-app-layout>
