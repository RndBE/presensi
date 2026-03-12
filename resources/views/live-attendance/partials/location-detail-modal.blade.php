        <!-- =============================
     MODAL LOCATION DETAIL
============================= -->
<div x-show="openLocationDetail" x-cloak
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
     x-transition.opacity>
    <div class="bg-white dark:bg-gray-900 rounded-xl p-6 w-full max-w-lg shadow-lg"
         @click.away="openLocationDetail = false">

        <h2 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200">
            GPS Location Details
        </h2>

        <template x-if="selectedLocation && selectedLocation.points.length > 0">
            <table class="w-full text-sm border dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-2 text-left">Name</th>
                        <th class="px-3 py-2 text-left">Lat</th>
                        <th class="px-3 py-2 text-left">Lng</th>
                        <th class="px-3 py-2 text-left">Radius</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="p in selectedLocation.points">
                        <tr class="border-t dark:border-gray-700">
                            <td class="px-3 py-2" x-text="p.name"></td>
                            <td class="px-3 py-2" x-text="p.latitude"></td>
                            <td class="px-3 py-2" x-text="p.longitude"></td>
                            <td class="px-3 py-2" x-text="p.radius + ' m'"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </template>

        <div class="mt-4 text-right">
            <button class="px-4 py-2 bg-gray-700 text-white rounded-lg"
                    @click="openLocationDetail = false">
                Close
            </button>
        </div>
    </div>
</div>
