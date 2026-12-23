<ul class="-mx-1 flex flex-wrap gap-0.5">
    @foreach($socialLinks as $link)
        <li>
            <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
               aria-label="{{ $link['label'] }}" title="{{ $link['label'] }}"
               class="block rounded-full p-1 hover:ring-2 hover:ring-inset hover:ring-signal focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-signal">
                @include('portfolio.partials.social-badge', ['platform' => $link['platform']])
            </a>
        </li>
    @endforeach
</ul>
