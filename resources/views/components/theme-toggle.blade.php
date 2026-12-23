<button type="button" data-theme-toggle aria-label="Switch between light and dark mode"
        {{ $attributes->merge(['class' => 'flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-signal hover:bg-device focus-visible:outline focus-visible:outline-2 focus-visible:outline-signal']) }}>
    {{-- Sun in dark mode, moon in light mode --}}
    <svg aria-hidden="true" class="hidden h-[22px] w-[22px] dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <circle cx="12" cy="12" r="4.5"/>
        <path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.500 12H22M4.900 4.900l1.800 1.800M17.300 17.300l1.800 1.800M4.900 19.100l1.800-1.800M17.300 6.700l1.800-1.800"/>
    </svg>
    <svg aria-hidden="true" class="h-[22px] w-[22px] dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
        <path d="M20.500 14.500A8.500 8.500 0 0 1 9.500 3.500a8.500 8.500 0 1 0 11 11z"/>
    </svg>
</button>
