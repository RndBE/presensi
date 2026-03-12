<x-app-layout :title="'Company Info'">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <h3 class="mb-5 text-lg font-semibold text-gray-800 lg:mb-7 dark:text-white/90">
            Company Info
        </h3>

        <div class="mb-6 rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
            <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex w-full flex-col items-center gap-6 xl:flex-row">
                    <div class="h-20 w-32 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-800">
                        <img
                            src="{{ $companyInfo && $companyInfo->company_logo
                                ? asset('uploads/company/' . $companyInfo->company_logo)
                                : 'src/images/user/owner.jpg' }}"
                            alt="Logo"
                            class="h-full w-full object-cover">
                    </div>
                    <div class="order-3 xl:order-2">
                        <h4 class="mb-2 text-center text-lg font-semibold text-gray-800 xl:text-left dark:text-white/90">
                        Company Logo
                        </h4>
                        <div class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left">
                            <button @click="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'upload-logo-modal' }))" class="shadow-theme-xs flex w-full items-center justify-center gap-2 rounded-full border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 lg:inline-flex lg:w-auto dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                                <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z" fill=""></path>
                                </svg>
                                Upload Logo
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6 rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 lg:mb-6 dark:text-white/90">
                        Company Info
                    </h4>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Company name</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->company_name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Company phone number</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->phone ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Email</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->email ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Address</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->address ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Province</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->province_name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">City</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->city_name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Industry</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->industry ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Company Size</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $companyInfo->company_size ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Button Add / Edit --}}
                <button
                    @click="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'company-info-modal' }))"
                    class="flex items-center justify-center gap-2 rounded-full px-5 py-3 text-sm font-medium
                        border bg-white shadow-theme-xs transition
                        border-gray-300 text-gray-700 hover:bg-gray-50 hover:text-gray-900
                        dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.05]">

                    @if($companyInfo)
                        {{-- Icon Edit --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
                    @else
                        {{-- Icon Add --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                            class="stroke-current"
                            fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 3v12M3 9h12" />
                        </svg>
                    @endif
                </button>
            </div>
        </div>

        <div class="mb-6 rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 lg:mb-6 dark:text-white/90">
                        Tax Info
                    </h4>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">NPWP 15 digit(old)</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $taxInfo->npwp_old ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">NPWP 16 digit(new)</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $taxInfo->npwp_new ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Company taxable date</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $taxInfo->taxable_date ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Tax person name</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $taxInfo->tax_person_name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Tax person NPWP 15 digit(old)</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $taxInfo->tax_person_npwp_old ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Tax person NPWP 16 digit(new)</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                {{ $taxInfo->tax_person_npwp_new ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Button Add / Edit --}}
                <button
                    @click="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'tax-info-modal' }))"
                    class="flex items-center justify-center gap-2 rounded-full px-5 py-3 text-sm font-medium
                        border bg-white shadow-theme-xs transition
                        border-gray-300 text-gray-700 hover:bg-gray-50 hover:text-gray-900
                        dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.05]">

                    @if($taxInfo)
                        {{-- Icon Edit --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
                    @else
                        {{-- Icon Add --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                            class="stroke-current"
                            fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 3v12M3 9h12" />
                        </svg>
                    @endif
                </button>
            </div>
        </div>
    </div>
    @include('company_info.form_company_info')
    @include('company_info.form_upload_logo')
    @include('company_info.form_tax_info')
</x-app-layout>
