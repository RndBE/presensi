<!-- ============================================ -->
<!-- LOCATION MODAL                               -->
<!-- ============================================ -->
<div x-show="openModal"
    x-transition.opacity
    class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

    <div @click.away="openModal = false"
        class="bg-white dark:bg-gray-900 w-full max-w-lg rounded-xl shadow-xl p-6">

        <h2 class="text-xl font-semibold mb-4 dark:text-gray-200">
            Add Location
        </h2>

        <!-- NAME -->
        <div class="mb-3">
            <label class="text-sm font-medium dark:text-gray-300">Location Name</label>
            <input required x-model="form.name" type="text"
                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-600
                       bg-gray-50 dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-200
                       focus:ring-2 focus:ring-blue-500">

            <p x-show="errors.name" x-text="errors.name"
                class="text-red-500 text-xs mt-1"></p>
        </div>

        <!-- RADIUS -->
        <div class="mb-3">
            <label class="text-sm font-medium dark:text-gray-300">Radius</label>
            <div class="relative">
                <button class="absolute top-1/2 right-0 inline-flex -translate-y-1/2 cursor-pointer items-center gap-1 border-l border-gray-200 py-3 pr-3 pl-3.5 text-sm font-medium text-gray-700 dark:border-gray-800 dark:text-gray-400">
                    <div>Meters</div>
                </button>

                <input required x-model="form.radius" type="number"
                    class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700
                           bg-transparent py-3 pr-[90px] pl-4 text-sm text-gray-800
                           dark:bg-gray-900 dark:text-white/90">
            </div>

            <p x-show="errors.radius" x-text="errors.radius"
                class="text-red-500 text-xs mt-1"></p>
        </div>

        <!-- SEARCH -->
        <div class="mb-3">
            <label class="text-sm font-medium dark:text-gray-300">Search Location</label>
            <input required id="searchInput" placeholder="Type address..."
                class="w-full mt-1 rounded-lg border border-gray-300 dark:border-gray-600
                       bg-gray-50 dark:bg-gray-800 px-3 py-2 text-gray-800 dark:text-gray-200
                       focus:ring-2 focus:ring-blue-500">

            <p x-show="errors.location" x-text="errors.location"
                class="text-red-500 text-xs mt-1"></p>
        </div>

        <!-- MAP -->
        <div id="map"
            class="w-full h-64 rounded-lg border border-gray-300 dark:border-gray-700 mb-4">
        </div>

        <!-- BUTTONS -->
        <div class="flex justify-end gap-3">
            <button type="button" @click="openModal = false"
                class="px-4 py-2 border rounded-lg dark:border-gray-600 dark:text-gray-200
                       hover:bg-gray-100 dark:hover:bg-gray-700">
                Cancel
            </button>

            <button type="button" @click="saveLocation()"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Save
            </button>
        </div>

    </div>
</div>
