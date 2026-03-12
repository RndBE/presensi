<x-app-layout :title="'Payroll Info'">
    <x-slot name="childSidebar">
        <x-child-sidebar :karyawan="$karyawan" />
    </x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6">

        <!-- ========================= Payroll Info ========================= -->
        <div x-data="{ editBankInfo: {{ $errors->any() ? 'true' : 'false' }} }" class="grid grid-cols-1 lg:grid-cols-12 gap-4 mt-6">

            <!-- Title + Description -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-semibold mb-1 text-gray-800 dark:text-gray-100">Bank information</h3>
            </div>

            <!-- VIEW MODE (DEFAULT) -->
            <div class="lg:col-span-7" x-show="!editBankInfo">
                <ul class="space-y-1">
                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Bank name</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->payrollInfo->bank_name ?? '-' }}
                        </div>
                    </li>
                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Bank account</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->payrollInfo->account_number ?? '-' }}
                        </div>
                    </li>
                    <li class="py-2 flex">
                        <div class="w-40 font-semibold text-gray-700 dark:text-gray-300">Bank account holder</div>
                        <div class="flex-1 text-gray-800 dark:text-gray-100">
                            {{ $karyawan->payrollInfo->holder_name ?? '-' }}
                        </div>
                    </li>
                </ul>
            </div>

            <!-- EDIT MODE (FORM) -->
            <div class="lg:col-span-7" x-show="editBankInfo" x-transition>
                <form method="POST" action="{{ route('employee.updateBankInfo', $karyawan->id) }}" class="space-y-1">
                    @csrf
                    @method('PUT')

                    {{-- Bank name --}}
                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Bank name</label>
                        <div class="flex-1">
                            <input type="text" name="bank_name" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('bank_name', $karyawan->payrollInfo->bank_name) }}">
                        </div>
                    </div>

                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Bank account</label>
                        <div class="flex-1">
                            <input type="text" name="account_number" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('account_number', $karyawan->payrollInfo->account_number) }}">
                        </div>
                    </div>

                    <div class="py-2 flex">
                        <label class="w-40 font-medium text-gray-700 dark:text-gray-300">Bank account holder</label>
                        <div class="flex-1">
                            <input type="text" name="holder_name" required
                                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-700
                                                bg-white dark:bg-gray-800 px-3 py-2 text-gray-700 dark:text-gray-200
                                                focus:ring-2 focus:ring-blue-500"
                                value="{{ old('holder_name', $karyawan->payrollInfo->holder_name) }}">
                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Save
                        </button>

                        <button type="button"
                            @click="editBankInfo = false"
                            class="text-gray-800 dark:text-gray-100 px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>


            <!-- Edit Button -->
            <div class="lg:col-span-2 flex items-start" x-show="!editBankInfo">
                <button
                    @click="editBankInfo = true"
                    class="text-gray-800 dark:text-gray-100 px-4 py-2 text-sm rounded-lg border border-gray-300 hover:bg-gray-100 dark:border-gray-700 dark:hover:bg-gray-700">
                    Edit
                </button>
            </div>

        </div>


        <div class="border-b border-gray-200 dark:border-gray-700 my-6"></div>

        <!-- ========================= TAX INFO ========================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 pb-8">
            <!-- Title -->
            <div class="lg:col-span-3">
                <h3 class="text-lg font-semibold mb-1 text-gray-800 dark:text-gray-100">
                    Tax Info
                </h3>
            </div>

            <!-- =================== VIEW MODE =================== -->
            <div class="lg:col-span-7">

            </div>
        </div>


    </div>
</x-app-layout>
