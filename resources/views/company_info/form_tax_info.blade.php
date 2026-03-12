<x-modal name="tax-info-modal" maxWidth="2xl" position="center" class="overflow-visible">
    <div class="p-6 space-y-5" x-data="taxInfoForm()" x-init="init()">

        {{-- Title --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                {{ $taxInfo ? 'Update Tax Info' : 'Add Tax Info' }}
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'tax-info-modal' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Form --}}
        <form method="POST"
              action="{{ $taxInfo
                    ? route('tax_info.update', $taxInfo->id)
                    : route('tax_info.store') }}"
              @submit="loading = true">

            @csrf
            @if($taxInfo)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">NPWP 15 digit(old)</label>
                    <input type="text" name="npwp_old"
                        value="{{ old('npwp_old', $taxInfo->npwp_old ?? '') }}"
                        class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('npwp_old')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">NPWP 16 digit(new)</label>
                    <input type="text" name="npwp_new"
                        value="{{ old('npwp_new', $taxInfo->npwp_new ?? '') }}"
                        class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('npwp_new')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div x-data x-init="flatpickr($refs.taxable_date, {
                        dateFormat: 'Y-m-d',
                        allowInput: true
                    })">

                    <label class="text-sm font-medium dark:text-gray-300">Company taxable date</label>

                    <input
                        x-ref="taxable_date"
                        type="text"
                        name="taxable_date"
                        value="{{ old('taxable_date', $taxInfo->taxable_date ?? '') }}"
                        class="mt-1 w-full rounded-lg border dark:border-gray-700 px-3 py-2
                            dark:bg-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-blue-500"
                        placeholder="Select date"
                        autocomplete="off"
                    >

                    @error('taxable_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Tax person name</label>
                    <input type="text" name="tax_person_name"
                        value="{{ old('tax_person_name', $taxInfo->tax_person_name ?? '') }}"
                        class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('tax_person_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Tax person NPWP 15 digit(old)</label>
                    <input type="text" name="tax_person_npwp_old"
                        value="{{ old('tax_person_npwp_old', $taxInfo->tax_person_npwp_old ?? '') }}"
                        class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('tax_person_npwp_old')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-sm font-medium dark:text-gray-300">Tax person NPWP 16 digit(new)</label>
                    <input type="text" name="tax_person_npwp_new"
                        value="{{ old('tax_person_npwp_new', $taxInfo->tax_person_npwp_new ?? '') }}"
                        class="w-full mt-1 rounded-lg border dark:border-gray-700 px-3 py-2 dark:bg-gray-800 dark:text-gray-200">
                    @error('tax_person_npwp_new')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            {{-- Buttons --}}
            <div class="flex justify-end mt-18 gap-2 pt-6">
                <button type="button"
                        @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'tax-info-modal' }))"
                        class="px-4 py-2 rounded-lg border dark:border-gray-600 text-gray-700 dark:text-gray-300">
                    Cancel
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                    {{ $taxInfo ? 'Update' : 'Save' }}
                </button>
            </div>
        </form>
    </div>
</x-modal>
