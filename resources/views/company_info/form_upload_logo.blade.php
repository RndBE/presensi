<x-modal name="upload-logo-modal" maxWidth="2xl" position="center" class="overflow-visible">
    <div class="p-6 space-y-5" x-data="companyInfoForm()" x-init="init()">

        {{-- Title --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                {{ $companyInfo ? 'Update Company Info' : 'Add Company Info' }}
            </h2>

            <button
                @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'upload-logo-modal' }))"
                class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Form --}}
        <form action="{{ route('company_info.upload_logo') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="file" name="company_logo"
                   class="w-full text-sm border rounded-lg p-2 dark:bg-gray-700 dark:text-gray-200">

            @error('company_logo')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <div class="flex justify-end gap-3 mt-5">
                <button type="button" @click="isProfileInfoModal=false"
                        class="px-4 py-2 rounded-lg border dark:border-gray-700 text-gray-600 dark:text-gray-300">
                    Cancel
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Upload
                </button>
            </div>
        </form>
    </div>
</x-modal>
