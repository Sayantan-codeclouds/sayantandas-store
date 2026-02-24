@section('title', 'Videos')

@include('partials.header')

<div style="max-width:1000px; margin:30px auto; display:flex; gap:24px;">

    <!-- SIDE MENU -->
    <aside style="width:220px; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
        <nav>
            <ul style="list-style:none; padding:0; margin:0;">
                <li style="margin-bottom:10px;">
                    <a href="{{ route('profile') }}"
                       style="display:block; padding:10px; text-decoration:none; color:inherit;
                              {{ request()->routeIs('profile') ? 'background:#f0f8ff; font-weight:600;' : '' }}">
                        Profile
                    </a>
                </li>

                <li style="margin-bottom:10px;">
                    <a href="{{ route('profile.videos') }}"
                       style="display:block; padding:10px; text-decoration:none; color:inherit;
                              {{ request()->routeIs('profile.videos') ? 'background:#f0f8ff; font-weight:600;' : '' }}">
                        Videos
                    </a>
                </li>

                <li>
                    <a href="{{ route('profile.payments') }}"
                       style="display:block; padding:10px; text-decoration:none; color:inherit;
                              {{ request()->routeIs('profile.payments') ? 'background:#f0f8ff; font-weight:600;' : '' }}">
                        Payments
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main style="flex:1; background:white; padding:24px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
        <h1>Videos</h1>

        @if(isset($videos) && count($videos))
            @foreach($videos as $video)
                <div style="margin-top:25px;">
                    <h3 style="margin-bottom:10px;">{{ $video->title }}</h3>

                    <!-- Vimeo Video Embed -->
                    <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:8px;">
                        <iframe 
                            src="{{ $video->embed_url }}"
                            frameborder="0"
                            allow="autoplay; fullscreen"
                            style="position:absolute; top:0; left:0; width:100%; height:100%;"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            @endforeach
        @else
            <p>No videos available yet.</p>
        @endif
    </main>
</div>

@include('partials.footer')
