<x-app-layout :title="'Create Shift'">

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
            Create Shift
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">
        <h2 class="text-xl font-medium text-gray-900 dark:text-gray-100 mb-4">
            Create Shift
        </h2>
        <div class="max-w-2xl">
            <form action="{{ route('attendance.shift.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- =============================== -->
                <!-- SHIFT NAME & CODE -->
                <!-- =============================== -->
                <div class="grid grid-cols-1 md:grid-cols-1 gap-6">

                    <!-- SHIFT NAME -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Shift Name*
                        </label>
                        <input type="text" name="name" required
                            class="mt-1 w-full md:w-80 rounded-lg border border-gray-300 px-3 py-2
                                dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    </div>

                    <!-- SHIFT CODE -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Shift Code*
                        </label>
                        <input type="text" name="code" required pattern="[A-Za-z0-9]+"
                            title="Only letters & numbers allowed"
                            class="mt-1 w-full md:w-80 rounded-lg border border-gray-300 px-3 py-2
                                dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">
                    </div>
                </div>


                <!-- =============================== -->
                <!-- SCHEDULE IN / OUT -->
                <!-- =============================== -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Schedule In -->
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Schedule In*
                        </label>
                        <div class="relative">
                            <input type="time" name="schedule_in" required onclick="this.showPicker()"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                                    dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border
                                    border-gray-300 bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800
                                    dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <!-- clock icon -->
                                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M3.04175 9.99984C3.04175 6.15686 6.1571 3.0415 10.0001 3.0415C13.8431 3.0415 16.9584 6.15686 16.9584 9.99984C16.9584 13.8428 13.8431 16.9582 10.0001 16.9582C6.1571 16.9582 3.04175 13.8428 3.04175 9.99984ZM10.0001 1.5415C5.32867 1.5415 1.54175 5.32843 1.54175 9.99984C1.54175 14.6712 5.32867 18.4582 10.0001 18.4582C14.6715 18.4582 18.4584 14.6712 18.4584 9.99984C18.4584 5.32843 14.6715 1.5415 10.0001 1.5415ZM9.99998 10.7498C9.58577 10.7498 9.24998 10.4141 9.24998 9.99984V5.4165C9.24998 5.00229 9.58577 4.6665 9.99998 4.6665C10.4142 4.6665 10.75 5.00229 10.75 5.4165V9.24984H13.3334C13.7476 9.24984 14.0834 9.58562 14.0834 9.99984C14.0834 10.4141 13.7476 10.7498 13.3334 10.7498H10.0001H9.99998Z">
                                    </path>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Schedule Out -->
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Schedule Out*
                        </label>
                        <div class="relative">
                            <input type="time" name="schedule_out" required onclick="this.showPicker()"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                                    dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300
                                    bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 dark:border-gray-700
                                    dark:bg-gray-900 dark:text-white/90">
                            <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <!-- icon sama -->
                                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M3.04175 9.99984C3.04175 6.15686 6.1571 3.0415 10.0001 3.0415C13.8431 3.0415 16.9584 6.15686 16.9584 9.99984C16.9584 13.8428 13.8431 16.9582 10.0001 16.9582C6.1571 16.9582 3.04175 13.8428 3.04175 9.99984ZM10.0001 1.5415C5.32867 1.5415 1.54175 5.32843 1.54175 9.99984C1.54175 14.6712 5.32867 18.4582 10.0001 18.4582C14.6715 18.4582 18.4584 14.6712 18.4584 9.99984C18.4584 5.32843 14.6715 1.5415 10.0001 1.5415ZM9.99998 10.7498C9.58577 10.7498 9.24998 10.4141 9.24998 9.99984V5.4165C9.24998 5.00229 9.58577 4.6665 9.99998 4.6665C10.4142 4.6665 10.75 5.00229 10.75 5.4165V9.24984H13.3334C13.7476 9.24984 14.0834 9.58562 14.0834 9.99984C14.0834 10.4141 13.7476 10.7498 13.3334 10.7498H10.0001H9.99998Z">
                                    </path>
                                </svg>
                            </span>
                        </div>
                    </div>

                </div>


                <!-- =============================== -->
                <!-- BREAK TIME -->
                <!-- =============================== -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Break Start
                        </label>
                        <div class="relative">
                            <input type="time" name="break_start" onclick="this.showPicker()"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                                    dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border
                                    border-gray-300 bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800
                                    dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <span class="absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M3.04175 9.99984C3.04175 6.15686 6.1571 3.0415 10.0001 3.0415C13.8431 3.0415 16.9584 6.15686 16.9584 9.99984C16.9584 13.8428 13.8431 16.9582 10.0001 16.9582C6.1571 16.9582 3.04175 13.8428 3.04175 9.99984ZM10.0001 1.5415C5.32867 1.5415 1.54175 5.32843 1.54175 9.99984C1.54175 14.6712 5.32867 18.4582 10.0001 18.4582C14.6715 18.4582 18.4584 14.6712 18.4584 9.99984C18.4584 5.32843 14.6715 1.5415 10.0001 1.5415ZM9.99998 10.7498C9.58577 10.7498 9.24998 10.4141 9.24998 9.99984V5.4165C9.24998 5.00229 9.58577 4.6665 9.99998 4.6665C10.4142 4.6665 10.75 5.00229 10.75 5.4165V9.24984H13.3334C13.7476 9.24984 14.0834 9.58562 14.0834 9.99984C14.0834 10.4141 13.7476 10.7498 13.3334 10.7498H10.0001H9.99998Z">
                                    </path>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Break End
                        </label>
                        <div class="relative">
                            <input type="time" name="break_end" onclick="this.showPicker()"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                                    dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border
                                    border-gray-300 bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800
                                    dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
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


                <!-- =============================== -->
                <!-- SHIFT COLOR -->
                <!-- =============================== -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Shift Color (Optional)</label>
                    <div class="flex items-center gap-4 mt-1">
                        <input type="color" name="color"
                            class="h-10 w-12 cursor-pointer border rounded">
                    </div>
                </div>


                <!-- =============================== -->
                <!-- LABEL DROPDOWN WITH ADD FEATURE -->
                <!-- =============================== -->
                <div x-data="labelManager()" x-init="init()" class="w-64">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Label</label>

                    <div class="relative">
                        <select x-model="selected" name="label"
                            class="w-full rounded-lg border px-3 py-2 pr-9
                                dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">

                            <option value="">— Select Label —</option>

                            <template x-for="l in labels" :key="l">
                                <option :value="l" x-text="l"></option>
                            </template>

                            <option value="_add_new">+ Add new label…</option>
                        </select>
                    </div>

                    <!-- INPUT POPUP -->
                    <div x-show="showInput" x-transition
                        class="mt-2 p-3 rounded-lg border bg-white dark:bg-gray-800 dark:border-gray-700 shadow">

                        <p class="text-sm mb-2 text-gray-700 dark:text-gray-300">Add New Label</p>

                        <input type="text"
                            x-model="newLabel"
                            @keyup.enter="addLabel()"
                            placeholder="Type label name and press Enter"
                            class="w-full rounded-lg border px-3 py-2 text-sm
                                    dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">

                        <button type="button"
                                @click="addLabel()"
                                class="mt-2 w-full bg-blue-600 text-white rounded-lg py-2 text-sm">
                            Add
                        </button>
                    </div>
                </div>

                <!-- =============================== -->
                <!-- DESCRIPTION -->
                <!-- =============================== -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Description (Optional)</label>
                    <textarea name="description" rows="3"
                        class="mt-1 w-full md:w-2/3 rounded-lg border px-3 py-2
                            dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200"></textarea>
                </div>


                <!-- =============================== -->
                <!-- ATTENDANCE VALIDATION -->
                <!-- =============================== -->
                <div x-data="{ enableValidation:false }">
                    <!-- TOGGLE SWITCH -->
                    <label class="flex items-center gap-3 cursor-pointer select-none">

                        <!-- HIDDEN CHECKBOX (BINDING) -->
                        <input type="checkbox" x-model="enableValidation" name="enable_validation" class="hidden">

                        <!-- TOGGLE UI -->
                        <div
                            class="relative w-11 h-6 bg-gray-300 rounded-full transition-all"
                            :class="enableValidation ? 'bg-green-600' : 'bg-gray-300'"
                        >
                            <div
                                class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transform transition-all"
                                :class="enableValidation ? 'translate-x-5' : ''"
                            ></div>
                        </div>

                        <span class="font-medium dark:text-gray-200">
                            Enable Attendance Validation
                        </span>
                    </label>

                    <!-- FIELDS SHOW/HIDE -->
                    <div x-show="enableValidation" x-transition class="mt-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="mb-3">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Clock in minimum before</label>
                                <div class="relative">
                                    <!-- Satuan -->
                                    <div class="absolute top-1/2 right-0 -translate-y-1/2 flex items-center border-l border-gray-200
                                                dark:border-gray-700 px-3 py-2 text-sm text-gray-600 dark:text-gray-400">
                                        minutes
                                    </div>
                                    <!-- Input -->
                                    <input type="number" name="min_clock_in"
                                        class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            bg-transparent py-2 pr-[85px] pl-4 text-sm text-gray-800
                                            dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Clock out maximum after</label>
                                <div class="relative">
                                    <!-- Satuan -->
                                    <div class="absolute top-1/2 right-0 -translate-y-1/2 flex items-center border-l border-gray-200
                                                dark:border-gray-700 px-3 py-2 text-sm text-gray-600 dark:text-gray-400">
                                        minutes
                                    </div>

                                    <!-- Input -->
                                    <input type="number" name="max_clock_out"
                                        class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            bg-transparent py-2 pr-[85px] pl-4 text-sm text-gray-800
                                            dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                        </div>

                    </div>


                </div>


                <!-- =============================== -->
                <!-- GRACE PERIOD -->
                <!-- =============================== -->
                <div x-data="{ enableGrace:false }">
                    <!-- TOGGLE SWITCH -->
                    <label class="flex items-center gap-3 cursor-pointer select-none">

                        <!-- HIDDEN CHECKBOX (BINDING) -->
                        <input type="checkbox" x-model="enableGrace" name="enable_grace" class="hidden">

                        <!-- TOGGLE UI -->
                        <div
                            class="relative w-11 h-6 bg-gray-300 rounded-full transition-all"
                            :class="enableGrace ? 'bg-green-600' : 'bg-gray-300'"
                        >
                            <div
                                class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transform transition-all"
                                :class="enableGrace ? 'translate-x-5' : ''"
                            ></div>
                        </div>

                        <span class="font-medium dark:text-gray-200">
                            Enable Grace Period
                        </span>
                    </label>

                    <!-- FIELDS SHOW/HIDE -->
                    <div x-show="enableGrace" x-transition class="mt-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="mb-3">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Clock In Dispensation</label>
                                <div class="relative">
                                    <!-- Satuan -->
                                    <div class="absolute top-1/2 right-0 -translate-y-1/2 flex items-center border-l border-gray-200
                                                dark:border-gray-700 px-3 py-2 text-sm text-gray-600 dark:text-gray-400">
                                        minutes
                                    </div>
                                    <!-- Input -->
                                    <input type="number" name="grace_in"
                                        class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            bg-transparent py-2 pr-[85px] pl-4 text-sm text-gray-800
                                            dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Clock Out Dispensation</label>
                                <div class="relative">
                                    <!-- Satuan -->
                                    <div class="absolute top-1/2 right-0 -translate-y-1/2 flex items-center border-l border-gray-200
                                                dark:border-gray-700 px-3 py-2 text-sm text-gray-600 dark:text-gray-400">
                                        minutes
                                    </div>

                                    <!-- Input -->
                                    <input type="number" name="grace_out"
                                        class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            bg-transparent py-2 pr-[85px] pl-4 text-sm text-gray-800
                                            dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- =============================== -->
                <!-- AUTO OVERTIME -->
                <!-- =============================== -->
                <div x-data="{ enableOT:false }">
                    <!-- TOGGLE SWITCH -->
                    <label class="flex items-center gap-3 cursor-pointer select-none">

                        <!-- HIDDEN CHECKBOX (BINDING) -->
                        <input type="checkbox" x-model="enableOT" name="enable_ot" class="hidden">

                        <!-- TOGGLE UI -->
                        <div
                            class="relative w-11 h-6 bg-gray-300 rounded-full transition-all"
                            :class="enableOT ? 'bg-green-600' : 'bg-gray-300'"
                        >
                            <div
                                class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transform transition-all"
                                :class="enableOT ? 'translate-x-5' : ''"
                            ></div>
                        </div>

                        <span class="font-medium dark:text-gray-200">
                            Enable auto overtime
                        </span>
                    </label>

                    <!-- FIELDS SHOW/HIDE -->
                    <div x-show="enableOT" x-transition class="mt-4 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="mb-3">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Overtime before</label>
                                <div class="relative">
                                    <!-- Satuan -->
                                    <div class="absolute top-1/2 right-0 -translate-y-1/2 flex items-center border-l border-gray-200
                                                dark:border-gray-700 px-3 py-2 text-sm text-gray-600 dark:text-gray-400">
                                        minutes
                                    </div>
                                    <!-- Input -->
                                    <input type="number" name="ot_before"
                                        class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            bg-transparent py-2 pr-[85px] pl-4 text-sm text-gray-800
                                            dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Overtime after</label>
                                <div class="relative">
                                    <!-- Satuan -->
                                    <div class="absolute top-1/2 right-0 -translate-y-1/2 flex items-center border-l border-gray-200
                                                dark:border-gray-700 px-3 py-2 text-sm text-gray-600 dark:text-gray-400">
                                        minutes
                                    </div>

                                    <!-- Input -->
                                    <input type="number" name="ot_after"
                                        class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                                            bg-transparent py-2 pr-[85px] pl-4 text-sm text-gray-800
                                            dark:bg-gray-900 dark:text-white/90">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- =============================== -->
                <!-- LOCATION SETTINGS -->
                <!-- =============================== -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Enable Location Settings
                    </label>

                    <select name="location_setting_id"
                        class="mt-1 w-full md:w-80 rounded-lg border px-3 py-2
                            dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200">

                        <option value="">— None —</option>

                        @foreach ($locationSettings as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->location_name }}</option>
                        @endforeach

                    </select>
                </div>

                <!-- =============================== -->
                <!-- SUBMIT -->
                <!-- =============================== -->
                <div class="flex justify-end mt-6 gap-3">
                    <a href="{{ route('attendance.shift') }}"
                        class="px-5 py-2 rounded-lg border border-gray-300
                            text-gray-700 dark:text-gray-900 dark:border-gray-600
                            bg-white hover:bg-gray-100 dark:hover:bg-gray-700
                            transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Save Shift
                    </button>
                </div>


            </form>
        </div>
    </div>

    <script>
        function labelManager() {
            return {
                labels: ["None", "WFO", "WFH"],
                selected: "",
                showInput: false,
                newLabel: "",

                init() {
                    this.$watch("selected", value => {
                        if (value === "_add_new") {
                            this.openInput();
                        } else {
                            this.showInput = false; // penting
                        }
                    });
                },

                openInput() {
                    this.showInput = true;
                    this.newLabel = "";
                    this.$nextTick(() => {
                        const field = document.querySelector("input[x-model='newLabel']");
                        field?.focus();
                    });
                },

                addLabel() {
                    let label = this.newLabel.trim();
                    if (!label) return;

                    if (!this.labels.includes(label)) {
                        this.labels.push(label);
                    }

                    this.selected = label;
                    this.showInput = false;
                    this.newLabel = "";
                }
            }
        }
    </script>
    <!-- ===================================================== -->
    <!-- JAVASCRIPT (Alpine Controller) -->
    <!-- ===================================================== -->
    <script>
        function shiftForm() {
            return {

                name: "",
                code: "",
                codeError: false,

                schedule_in: "",
                schedule_out: "",
                break_start: "",
                break_end: "",

                color: "#3b82f6",

                labels: ["Morning", "Evening", "Night"],

                enableValidation: false,
                min_clock_in: "",
                max_clock_out: "",

                enableGrace: false,
                grace: "",

                enableOT: false,
                ot_before: "",
                ot_after: "",

                enableLocation: false,

                validateCode() {
                    // no space, no special char
                    this.codeError = /[^A-Za-z0-9]/.test(this.code);
                }
            };
        }
    </script>

</x-app-layout>
