@extends('admin.layouts.app')

@section('title', 'Edit Video')

@section('content')

<h1>Edit Video</h1>

<form method="POST" action="{{ route('admin.videos.update', $video) }}">
    @csrf
    @method('PUT')

    <div style="margin-bottom:12px;">
        <label>Title</label><br>
        <input type="text" name="title"
               value="{{ $video->title }}" required
               style="width:100%;padding:8px;border-radius:6px;border:1px solid #d1d5db;">
    </div>

    <div style="margin-bottom:12px;">
        <label>Video URL or Embed Code</label><br>
        <textarea name="embed_src" rows="3" required
                  style="width:100%;padding:8px;border-radius:6px;border:1px solid #d1d5db;">{{ $video->embed_src }}</textarea>
    </div>

    <div style="margin-bottom:12px;">
        <label>Description</label><br>
        <textarea name="description" rows="3"
                  style="width:100%;padding:8px;border-radius:6px;border:1px solid #d1d5db;">{{ $video->description }}</textarea>
    </div>

    <button
        style="padding:8px 14px;
               background:#16a34a;
               color:white;
               border:none;
               border-radius:6px;">
        Update Video
    </button>

    <a href="{{ route('admin.videos.index') }}"
       style="margin-left:10px;">Cancel</a>
</form>

@endsection
