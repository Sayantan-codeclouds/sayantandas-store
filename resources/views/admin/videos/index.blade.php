@extends('admin.layouts.app')

@section('title', 'Videos')

@section('content')


<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h1 style="margin:0;">Videos</h1>

    {{-- Flash --}}
@if(session('success'))
    <div style="background:#ecfdf5;color:#065f46;padding:10px;border-radius:6px;margin-bottom:12px;">
        {{ session('success') }}
    </div>
@endif

    <a href="{{ route('admin.videos.create') }}"
       style="padding:8px 14px;
              background:#2563eb;
              color:black imporant!;
              text-decoration:none;
              border-radius:6px;
              font-weight:500;">
        ➕ Add Video
    </a>
</div>

{{-- Search --}}
<div style="margin-bottom:14px;">
    <input type="text"
           id="videoSearch"
           placeholder="Search by title or description..."
           style="padding:8px 10px;
                  width:320px;
                  border:1px solid #d1d5db;
                  border-radius:6px;">
</div>

<div class="card">
<table id="videosTable" style="width:100%;border-collapse:collapse;">
    <thead>
        <tr style="background:#f1f5f9;">
            <th style="padding:10px;text-align:left;">Title</th>
            <th style="padding:10px;">Status</th>
            <th style="padding:10px;">Preview</th>
            <th style="padding:10px;">Created By</th>
            <th style="padding:10px;">Last Modified</th>
            <th style="padding:10px;">Modified By</th>
            <th style="padding:10px;">Action</th>
        </tr>
    </thead>

    <tbody>
    @forelse($videos as $video)
        <tr style="border-top:1px solid #e5e7eb;">
            {{-- Title --}}
            <td style="padding:10px;">
                <strong>{{ $video->title }}</strong><br>
                <small style="color:#555;">
                    {{ \Illuminate\Support\Str::limit($video->description, 70) }}
                </small>
            </td>

            {{-- Status --}}
            <td style="padding:10px;">
                @if($video->published)
                    <span style="color:#166534;font-weight:600;">Enabled</span>
                @else
                    <span style="color:#991b1b;font-weight:600;">Disabled</span>
                @endif
            </td>

            {{-- Preview --}}
            <td style="padding:10px;">
                @if(!empty($video->embed_html))
                    <button type="button"
                            onclick="openVideo({{ json_encode($video->embed_html) }})"
                            style="padding:6px 10px;
                                   background:#e5e7eb;
                                   border:none;
                                   border-radius:6px;
                                   cursor:pointer;">
                        View
                    </button>
                @else
                    <span style="color:#9ca3af;">—</span>
                @endif
            </td>

            {{-- Created By --}}
            <td style="padding:10px;">
                {{ $video->creator?->name ?? '—' }}
            </td>

            {{-- Last Modified --}}
            <td style="padding:10px;">
                {{ $video->updated_at?->format('d M Y') ?? '—' }}
            </td>

            {{-- Modified By --}}
            <td style="padding:10px;">
                {{ $video->updater?->name ?? '—' }}
            </td>

            {{-- Action --}}
            <td style="padding:10px;">

                <a href="{{ route('admin.videos.edit', $video) }}"
                style="padding:6px 10px;
                        background:#e5e7eb;
                        color:#111;
                        text-decoration:none;
                        border-radius:6px;
                        margin-right:6px;">
                    Edit
                </a>

                <form method="POST"
                      action="{{ route('admin.videos.toggle', $video) }}"
                      style="display:inline;">
                    @csrf
                    @method('PATCH')

                    <button
                        style="padding:6px 12px;
                               background:{{ $video->published ? '#dc2626' : '#16a34a' }};
                               color:white;
                               border:none;
                               border-radius:6px;
                               cursor:pointer;">
                        {{ $video->published ? 'Disable' : 'Enable' }}
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7"
                style="padding:16px;text-align:center;color:#6b7280;">
                No videos found.
            </td>
        </tr>
    @endforelse
    </tbody>
</table>
</div>

{{-- Pagination --}}
<div style="margin-top:16px;">
    {{ $videos->links() }}
</div>

{{-- ================= VIDEO PREVIEW MODAL ================= --}}
<div id="videoModal"
     style="display:none;
            position:fixed;
            inset:0;
            background:rgba(0,0,0,0.7);
            align-items:center;
            justify-content:center;
            z-index:9999;">

    <div style="background:white;
                padding:14px;
                border-radius:8px;
                width:70%;
                max-width:840px;
                box-shadow:0 10px 25px rgba(0,0,0,0.25);">

        <div style="text-align:right;margin-bottom:6px;">
            <button onclick="closeVideo()"
                    style="border:none;background:none;
                           font-size:18px;cursor:pointer;">
                ✖
            </button>
        </div>

        <div id="videoContainer"></div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
function openVideo(html) {
    document.getElementById('videoContainer').innerHTML = html;
    document.getElementById('videoModal').style.display = 'flex';
}

function closeVideo() {
    document.getElementById('videoContainer').innerHTML = '';
    document.getElementById('videoModal').style.display = 'none';
}

// Client-side search
document.getElementById('videoSearch').addEventListener('keyup', function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll('#videosTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';
    });
});
</script>

@endsection
