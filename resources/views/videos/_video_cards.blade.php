@foreach($videos as $video)
    <article class="video-card"
             data-title="{{ strtolower($video->title ?? '') }}"
             data-desc="{{ strtolower($video->description ?? '') }}">

        <div class="video-card-inner">
            <div class="video-title">{{ $video->title ?? 'Untitled Video' }}</div>

            @if($isActive)
                <div class="video-embed-wrapper">
                    {{-- Use embed_html accessor or fallback --}}
                    {!! $video->embed_html ?? $video->embed_src ?? '' !!}
                </div>
            @else
                <div class="locked-placeholder">
                    Membership required to view this video
                </div>
            @endif

            @if($video->description)
                <p class="video-description">{{ $video->description }}</p>
            @endif
        </div>
    </article>
@endforeach
