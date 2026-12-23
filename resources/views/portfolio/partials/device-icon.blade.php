{{-- The device drawing for one page, used on the network map and in page headers --}}
<svg aria-hidden="true" class="h-8 w-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2">
    @switch($device)
        @case('about')
            <rect x="5" y="6" width="22" height="15" rx="2"/><path d="M2 26h28"/>
            @break
        @case('skills')
            <rect x="3" y="10" width="26" height="12" rx="2"/><path d="M8 16h2M13 16h2M18 16h2M23 16h2"/>
            @break
        @case('education')
            <circle cx="16" cy="16" r="12"/><path d="M16 4v9M13 10l3 3 3-3M16 28v-9M13 22l3-3 3 3M4 16h9M28 16h-9"/>
            @break
        @case('projects')
            <rect x="7" y="3" width="18" height="26" rx="2"/><path d="M11 9h10M11 14h10M15 23h2"/>
            @break
        @case('certificates')
            <path d="M16 3l11 4v8c0 7-5 12-11 14C10 27 5 22 5 15V7z"/><path d="M11 16l4 4 7-8"/>
            @break
        @case('contact')
            <path d="M9 25a6 6 0 0 1-1-12 8 8 0 0 1 15-2 7 7 0 0 1 1 14z"/>
            @break
    @endswitch
</svg>
