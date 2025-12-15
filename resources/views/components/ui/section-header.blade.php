<div class="section-header" data-reveal="fade-up">
    @if(isset($label))
        <span class="section-label">{{ $label }}</span>
    @endif
    
    <h2 class="section-title">{{ $title }}</h2>
    
    @if(isset($description))
        <p class="section-description">{{ $description }}</p>
    @endif

    @if(isset($link))
        <a href="{{ $link['url'] }}" class="section-link">
            {{ $link['text'] }}
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M3 8h10m0 0l-3-3m3 3l-3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    @endif
</div>