<x-app-layout :title="$user ? 'Edit User' : 'Add User'">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ $user ? 'Edit User' : 'Add User' }}
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto bg-white dark:bg-gray-800 shadow rounded-lg">

        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
            {{ $user ? 'Update User' : 'Create New User' }}
        </h3>

        {{-- Error Alert --}}
        @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg text-white" style="background-color:#B40404;">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tentukan action --}}
        <form action="{{ $user ? route('users.update', $user->id) : route('users.store') }}" method="POST" class="space-y-4">

            @csrf
            @if ($user)
                @method('PUT')
            @endif

            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                <input type="text" name="name"
                    value="{{ old('name', $user->name ?? '') }}"
                    class="w-full rounded-lg px-4 py-2 border dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                    required>
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $user->email ?? '') }}"
                    class="w-full rounded-lg px-4 py-2 border dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                    required>
            </div>

            {{-- Password (required jika create, optional jika edit) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Password {{ $user ? '(optional)' : '' }}
                </label>
                <input type="password" name="password"
                    class="w-full rounded-lg px-4 py-2 border dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                    {{ $user ? '' : 'required' }}>
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Confirm Password {{ $user ? '(optional)' : '' }}
                </label>
                <input type="password" name="password_confirmation"
                    class="w-full rounded-lg px-4 py-2 border dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                    {{ $user ? '' : 'required' }}>
            </div>

            {{-- Buttons --}}
            <div class="flex items-center justify-between mt-6">

                <a href="{{ route('users.index') }}"
                    class="px-4 py-2 rounded-lg border text-gray-800 dark:text-gray-200 dark:border-gray-600">
                    Cancel
                </a>

                <button type="submit"
                    class="px-5 py-2 rounded-lg text-white shadow transition"
                    style="background-color:#2E2E4D;"
                    onmouseover="this.style.backgroundColor='#3A3A63'"
                    onmouseout="this.style.backgroundColor='#2E2E4D'">

                    {{ $user ? 'Update User' : 'Save User' }}
                </button>
            </div>
        </form>
    </div>
    

</x-app-layout>
