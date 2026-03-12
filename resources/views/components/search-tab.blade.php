@props([
    'value' => '',
    'placeholder' => 'Search...',
    'name' => 'search',
    'tab' => 'grade',
    'action' => request()->url(),
])

<form method="GET" action="{{ $action }}"
    class="relative w-full xl:w-[300px]"
    x-data="{
        value: '{{ $value }}',
        timer: null,
        minChars: 2,

        changed() {
            clearTimeout(this.timer);

            this.timer = setTimeout(() => {

                if (this.value.length === 0) {
                    $el.submit();
                    return;
                }

                if (this.value.length >= this.minChars) {
                    $el.submit();
                }

            }, 500);
        }
    }">

    <!-- Preserve all URL params except search -->
    @foreach(request()->except(['search']) as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
    @endforeach

    <!-- Icon -->
    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 dark:text-white/30">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
    </span>

    <!-- Input -->
    <input
        x-model="value"
        x-on:input="changed"
        type="text"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10
            dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300
            bg-transparent py-2.5 pr-4 pl-11 text-sm text-gray-800 placeholder:text-gray-400
            focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900
            dark:text-white/90 dark:placeholder:text-white/30"
    >
</form>
