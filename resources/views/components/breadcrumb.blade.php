<!-- Dinamis breadcrumb -->
<nav aria-label="breadcrumb" class="w-max">
  <ol class="flex w-full flex-wrap items-center rounded-md py-2">
    @if(is_array($links) && count($links) > 0)
      @foreach($links as $i => $link)
        <li class="flex items-center text-sm text-slate-500">
          @if(isset($link['url']) && $link['url'])
            <a href="{{ $link['url'] }}" class="hover:text-slate-800 transition-colors duration-300">
              {{ $link['label'] }}
            </a>
          @else
            <span class="text-slate-800 font-semibold">{{ $link['label'] }}</span>
          @endif

          @if($i < count($links) - 1)
            <span class="pointer-events-none mx-2 text-slate-500">/</span>
          @endif
        </li>
      @endforeach
    @endif
  </ol>
</nav>
