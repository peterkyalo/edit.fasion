@if (! empty($breadcrumbs) && count($breadcrumbs) > 1)
<nav class="max-w-[1600px] mx-auto px-4 sm:px-5 pt-4 text-[12px] text-muted" aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-1.5">
        @foreach ($breadcrumbs as $crumb)
            @if (! $loop->first)<span class="text-hairline">/</span>@endif
            @if ($crumb['url'])
                <a href="{{ $crumb['url'] }}" class="hover:text-black hover:underline">{{ $crumb['label'] }}</a>
            @else
                <span class="text-black font-semibold">{{ $crumb['label'] }}</span>
            @endif
        @endforeach
    </ol>
</nav>
@endif
