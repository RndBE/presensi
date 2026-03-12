@props(['label'])

@php
    $iconClasses = $active ?? false ? 'menu-item-icon-active' : 'menu-item-icon-inactive';
@endphp

<li x-data="{
    open: false,
    hasActiveSubLink: false,
    isChildSidebar: false,

    init() {
        // Deteksi apakah berada di dalam child sidebar
        this.isChildSidebar = this.$el.closest('.child-sidebar-container') !== null;

        // Deteksi sub-link aktif
        this.hasActiveSubLink = this.$el.querySelector('.menu-dropdown-item-active') !== null;

        if (this.hasActiveSubLink) {
            this.open = true;
        }

        // Cek selected
        if ('{{ $selected ?? '' }}' === '{{ $label }}') {
            this.open = true;
        }
    }
}">
    <a href="#"
        @click.prevent="open = !open"
        class="menu-item group"
        :class="{
            'menu-item-active': (open || hasActiveSubLink),
            'menu-item-inactive': !(open || hasActiveSubLink)
        }"
    >

        {{-- ICON --}}
        <div class="{{ $iconClasses }}">
            {{ $slot }}
        </div>

        {{-- LABEL — tetap sama tampilannya, hanya logika hide yg beda --}}
        <span class="menu-item-text"
            :class="isChildSidebar
                ? (childSidebarToggle ? 'lg:hidden' : '')
                : (sidebarToggle ? 'lg:hidden' : '')">
            {{ $label }}
        </span>

        {{-- ARROW --}}
        <div class="menu-item-arrow ml-auto"
            :class="[
                open ? 'rotate-180' : '',
                isChildSidebar
                    ? (childSidebarToggle ? 'lg:hidden' : '')
                    : (sidebarToggle ? 'lg:hidden' : '')
            ]">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.79175 7.39584L10.0001 12.6042L15.2084 7.39585" stroke="currentColor" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>

    </a>

    {{-- DROPDOWN CHILD --}}
    <div class="overflow-hidden transform transition-all duration-300 ease-in-out"
        x-ref="dropdownPanel" x-show="open" x-collapse.duration.300ms>
        <ul class="flex flex-col gap-1 mt-2 menu-dropdown pl-9"
            :class="isChildSidebar
                ? (childSidebarToggle ? 'lg:hidden' : '')
                : (sidebarToggle ? 'lg:hidden' : '')">
            {{ $dropdownItems }}
        </ul>
    </div>
</li>
