<!-- =============================
     MODAL EMPLOYEE DETAIL
============================= -->
<div x-show="openEmployeeDetail" x-cloak
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
     x-transition.opacity>
    <div class="bg-white dark:bg-gray-900 rounded-xl p-6 w-full max-w-lg shadow-lg"
         @click.away="openEmployeeDetail = false">

        <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">
            Assigned Employees
        </h2>

        <template x-if="selectedLocation && selectedLocation.employees.length > 0">
            <table class="w-full text-sm border dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-2 text-left">Employee ID</th>
                        <th class="px-3 py-2 text-left">Name</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="emp in selectedLocation.employees">
                        <tr class="border-t dark:border-gray-700">
                            <td class="px-3 py-2" x-text="emp.employee_id"></td>
                            <td class="px-3 py-2" x-text="emp.name"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </template>

        <div class="mt-4 text-right">
            <button class="px-4 py-2 bg-gray-700 text-white rounded-lg"
                    @click="openEmployeeDetail = false">
                Close
            </button>
        </div>
    </div>
</div>
