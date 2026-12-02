@if (str_ends_with((string) $site['logo'], '.svg'))
    <span class="inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-white {{ $class ?? 'h-11 w-11' }}">
        @include('partials.logo-mark')
    </span>
@else
    <img src="{{ $site['logo'] }}" alt="Logo {{ $site['name'] }}"
         class="shrink-0 rounded-full bg-white object-contain {{ $class ?? 'h-11 w-11' }}">
@endif
