<x-app-layout :title="'Users'">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Users
        </h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-xl p-6" x-data="{ selectedUserName: '' }">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                User List
            </h3>

            <a href="{{ route('users.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl shadow transition"
                style="background-color: #2E2E4D; color: white;">
                <x-heroicon-o-plus class="w-5 h-5" />
                Add User
            </a>
        </div>

        <!-- Controls: Show Entries & Search -->
        <div class="flex flex-col md:flex-row items-center justify-between mb-4 gap-4">

            <!-- Show Entries (TailAdmin Style) -->
            <form method="GET" class="flex items-center gap-3">
                <span class="text-gray-500 dark:text-gray-400">Show</span>

                <div x-data="{ isOptionSelected: true }" class="relative z-20">
                    <select name="limit"
                        onchange="this.form.submit()"
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
                            dark:focus:border-brand-800 h-9 appearance-none rounded-lg border border-gray-300
                            bg-transparent pr-8 pl-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900
                            dark:text-white/90"
                        @click="isOptionSelected = true">

                        @foreach ([5,10,25,50,100] as $item)
                            <option value="{{ $item }}" {{ $limit == $item ? 'selected' : '' }}
                                class="dark:bg-gray-900 dark:text-gray-400">
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Chevron Icon -->
                    <span class="absolute top-1/2 right-2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.2">
                            <path d="M3.8 5.9L8 10.1l4.2-4.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>

                <span class="text-gray-500 dark:text-gray-400">entries</span>

                <input type="hidden" name="search" value="{{ $search }}">
            </form>

            <!-- Search Box -->
            <x-search name="search" :value="$search" action="{{ route('users.index') }}" placeholder="Search user..." />

        </div>

        <!-- Table -->
        <div class="overflow-hidden border border-gray-200 dark:border-gray-700 rounded-xl">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/40">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                            Name
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                            Email
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-100 dark:hover:bg-gray-700/40 transition">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $user->email }}</td>

                            <td class="px-4 py-3 text-right flex items-center justify-end gap-2">
                                {{-- Edit --}}
                                <a href="{{ route('users.edit', $user->id) }}"
                                    class="p-1.5 rounded-lg text-gray-400 dark:text-white/30 hover:bg-gray-100 hover:text-blue-600
                                        dark:hover:bg-white/10 dark:hover:text-blue-400 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                    </svg>
                                </a>

                                {{-- Delete --}}
                                <button
                                    x-on:click="
                                        selectedUserName = '{{ $user->name }}';
                                        $dispatch('open-modal', 'confirm-user-deletion');
                                        document.getElementById('deleteUserForm').action = '{{ route('users.destroy', $user->id) }}';
                                    "
                                    class="p-1.5 rounded-lg text-gray-400 dark:text-white/30 hover:bg-gray-100 hover:text-red-600
                                        dark:hover:bg-white/10 dark:hover:text-red-400 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <!-- Custom Pagination TailAdmin Style -->
            <x-pagination :paginator="$users" />
        </div>

        <!-- Delete Modal -->
        <x-modal name="confirm-user-deletion" :show="false" maxWidth="md" position="center">
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 dark:bg-red-900/40">
                    <svg class="h-10 w-10 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
                    </svg>
                </div>

                <h2 class="mt-4 text-xl font-semibold text-gray-900 dark:text-gray-100">
                    Hapus User?
                </h2>

                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    User <span class="font-bold text-red-600" x-text="selectedUserName"></span>
                    akan dihapus secara permanen.
                </p>

                <form id="deleteUserForm" method="POST" class="mt-6 flex justify-center gap-3">
                    @csrf
                    @method('DELETE')

                    <button type="button"
                        class="px-4 py-2 rounded-lg border dark:border-gray-600 text-gray-800 dark:text-gray-200"
                        x-on:click="$dispatch('close-modal', 'confirm-user-deletion')">
                        Cancel
                    </button>

                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                        Hapus
                    </button>
                </form>
            </div>
        </x-modal>
    </div>
</x-app-layout>
