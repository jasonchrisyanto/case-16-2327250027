{{-- Tampilan saat data kosong. Variabel: $icon, $title, $text, opsional $actionUrl & $actionLabel --}}
<div class="empty">
    <div class="empty-icon"><i class="bi bi-{{ $icon ?? 'inbox' }}"></i></div>
    <h6>{{ $title }}</h6>
    @isset($text) <p>{{ $text }}</p> @endisset
    @isset($actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-brand btn-sm">{{ $actionLabel }}</a>
    @endisset
</div>
