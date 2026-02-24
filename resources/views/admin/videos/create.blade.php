@extends('admin.layouts.app')

@section('title', 'Add Video')

@section('content')

<h1>Add Video</h1>

<form method="POST" action="{{ route('admin.videos.store') }}">
    @csrf

    <div style="margin-bottom:12px;">
        <label>Title</label><br>
        <input type="text" name="title" required
               style="width:100%;padding:8px;border-radius:6px;border:1px solid #d1d5db;">
    </div>

    <div style="margin-bottom:12px;">
        <label>Video URL or Embed Code (Vimeo)</label><br>
        <textarea name="embed_src" required rows="3"
                  style="width:100%;padding:8px;border-radius:6px;border:1px solid #d1d5db;"></textarea>
    </div>

    <div style="margin-bottom:12px;">
        <label>Description</label><br>
        <textarea name="description" rows="3"
                  style="width:100%;padding:8px;border-radius:6px;border:1px solid #d1d5db;"></textarea>
    </div>

    <button
        style="padding:8px 14px;
               background:#2563eb;
               color:white;
               border:none;
               border-radius:6px;">
        Save Video
    </button>

    <a href="{{ route('admin.videos.index') }}"
       style="margin-left:10px;">Cancel</a>
</form>

@endsection
