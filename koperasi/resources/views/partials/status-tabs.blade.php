{{-- Tab filter status. Variabel: $current, $route, $options (status => label), opsional $counts (status => jumlah) --}}
<nav class="filter-tabs">
    @foreach ($options as $value => $label)
        <a href="{{ route($route, array_filter(['status' => $value, 'q' => request('q')])) }}"
           class="{{ $current === $value ? 'active' : '' }}">
            {{ $label }}
            @if (! empty($counts[$value]))
                <span class="nav-count ms-1">{{ $counts[$value] }}</span>
            @endif
        </a>
    @endforeach
</nav>
