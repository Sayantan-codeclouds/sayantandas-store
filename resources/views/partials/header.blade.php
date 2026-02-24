<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'My Site')</title>
    <link rel="icon" type="image/png" href="{{ asset('storelogo.png') }}">
    
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f5f5f5; }

        header {
            background: #333;
            padding: 15px;
            color: white;
            display: flex;
            justify-content: space-between; /* pushes logout to RIGHT */
            align-items: center;
        }
/* Strong pagination overrides (use !important to beat other rules) */
.hidden sm:flex-1 sm:flex sm:gap-2 sm:items-center sm:justify-between { display:none !important; }


        .nav-left a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }

        .logout-btn {
            background: red;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>

    
</head>

<body>

<header>

    {{-- LEFT SIDE NAV --}}
    <div class="nav-left">
        <a href="/">Home</a>

        @guest
            {{-- visible only when NOT logged in --}}
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        @endguest

        @auth
            {{-- optional profile link --}}
            <a href="{{ route('profile') }}">My Profile</a>
        @endauth
        <a href="/contact">Contact Us</a>
    </div>

    {{-- RIGHT SIDE LOGOUT BUTTON --}}
    @auth
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    @endauth

</header>
<style>
    /* ---------- ACCOUNT LAYOUT ---------- */
.account-container { max-width:1100px; margin:40px auto; padding:0 18px; }
.account-grid { display:grid; grid-template-columns: 260px 1fr; gap:28px; align-items:start; }

/* ---------- SIDEBAR (card) ---------- */
.sidebar-card {
  background:#fff;
  border-radius:12px;
  padding:18px;
  box-shadow:0 6px 18px rgba(16,24,40,0.06);
  min-height:120px;
}

.sidebar-nav { display:flex; flex-direction:column; gap:10px; }

/* sidebar links */
.sidebar-item {
  display:block;
  padding:12px 14px;
  border-radius:8px;
  color:#111827;
  text-decoration:none;
  font-weight:600;
  transition:all .12s ease;
  border-left:4px solid transparent;
}

/* hover */
.sidebar-item:hover { background:#f8fafc; transform:translateX(2px); }

/* active like screenshot: pale blue bg + rounded left area + stronger color */
.sidebar-item--active {
  background:#eef6ff;
  color:#0b63d8;
  border-left-color:#60a5fa;
  box-shadow: inset 0 0 0 1px rgba(96,165,250,0.06);
}

/* ---------- MAIN CARD ---------- */
.card {
  background:#fff;
  border-radius:12px;
  padding:22px;
  box-shadow:0 10px 30px rgba(16,24,40,0.06);
}

/* header */
.card h1 { margin:0 0 12px 0; font-size:28px; color:#0f172a; }

/* avatar */
.avatar-box { width:220px; text-align:center; }
.avatar-frame {
  width:200px; height:200px; margin:0 auto;
  border-radius:12px; overflow:hidden; border:1px solid #eef2f7;
  background:#fff;
}
.avatar-frame img { width:100%; height:100%; object-fit:cover; }

/* form inputs (simple consistent look) */
.input, textarea { width:100%; padding:10px 12px; border-radius:8px; border:1px solid #e6e9ee; font-size:14px; }
.input:focus, textarea:focus { outline:none; box-shadow:0 0 0 3px rgba(99,102,241,0.07); border-color:#6366f1; }

/* buttons */
.btn { display:inline-block; padding:10px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600; }
.btn-primary { background:#2563eb; color:#fff; }
.btn-muted { background:#6b7280; color:#fff; }
.btn-ghost { background:transparent; color:#111827; border:1px solid #e6e9ee; }

/* membership badge */
.membership-active { padding:10px; border-radius:8px; background:#ecfdf5; border:1px solid #bbf7d0; color:#065f46; }

/* responsive */
@media (max-width:880px){
  .account-grid { grid-template-columns: 1fr; }
  .avatar-box { margin-bottom:18px; }
}
/* ---------- Video card visuals (match profile card look) ---------- */

.video-grid { 
  display:grid; 
  grid-template-columns:repeat(auto-fit, minmax(320px,1fr)); 
  gap:20px; 
}

/* main video card */
.video-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(16,24,40,0.06);
  transition: transform .12s ease, box-shadow .12s ease;
  overflow: hidden;
}

/* slightly lift on hover */
.video-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 14px 40px rgba(16,24,40,0.08);
}

.video-card-inner {
  padding: 16px;
  display:flex;
  flex-direction:column;
  gap:12px;
}

/* title */
.video-title {
  font-size:16px;
  font-weight:700;
  color:#0f172a;
  margin-bottom:6px;
}

/* embed wrapper - ensures iframes scale and are nicely rounded */
.video-embed-wrapper {
  width:100%;
  border-radius:10px;
  overflow:hidden;
  background:#000; /* helps letterboxing while loading */
}

/* style any iframe inside wrapper */
.video-embed-wrapper iframe,
.video-embed-wrapper video,
.video-embed-wrapper embed {
  display:block;
  width:100% !important;
  height:220px;
  border:0;
}

/* locked placeholder gets card-like look too */
.locked-placeholder {
  height:220px;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#6b7280;
  background:#fafafa;
  border-radius:8px;
  border:1px dashed #e6e9ee;
  font-weight:600;
}

/* description */
.video-description {
  color:#475569;
  font-size:14px;
  line-height:1.45;
  margin:0;
}

/* responsive: smaller video height on small screens */
@media (max-width:520px) {
  .video-embed-wrapper iframe,
  .video-embed-wrapper video,
  .video-embed-wrapper embed {
    height:180px;
  }
}
/* ---------- Pagination Fix ---------- */

.pagination {
    display:flex;
    gap:6px;
    justify-content:center;
    margin-top:22px;
}

.pagination > nav > div:first-child,
.pagination > nav > div:nth-child(2) {
    display:flex;
    gap:6px;
}

/* page buttons */
.pagination a,
.pagination span {
    padding:6px 10px;
    border-radius:6px;
    background:#fff;
    border:1px solid #e5e7eb;
    font-size:14px;
    color:#374151;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:32px;
}

/* active page */
.pagination .bg-gray-200,
.pagination .active {
    background:#2563eb !important;
    border-color:#2563eb !important;
    color:#fff !important;
}

/* hover */
.pagination a:hover {
    background:#f3f4f6;
}

/* hide big SVG icons */
.pagination svg {
    width:14px !important;
    height:14px !important;
}

</style>
<div style="padding: 20px;">
