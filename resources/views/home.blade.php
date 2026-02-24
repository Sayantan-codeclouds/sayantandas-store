@section('title', 'Home')

@include('partials.header')

<style>
  :root{
    --max-width:1100px;
    --accent: #2563eb;
    --muted:#6b7280;
    --card-bg: #fff;
    --radius: 12px;
    --shadow: 0 10px 30px rgba(16,24,40,0.06);
  }

  .home-wrap {
    max-width: var(--max-width);
    margin: 36px auto;
    padding: 0 18px;
  }

  .hero {
    display:grid;
    grid-template-columns: 1fr 420px;
    gap: 32px;
    align-items:center;
    margin-bottom:28px;
  }

  .hero-card {
    background: linear-gradient(180deg,#ffffff 0%, #fbfdff 100%);
    padding:28px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
  }

  .hero h1 {
    margin:0 0 8px 0;
    font-size:32px;
    line-height:1.05;
    color:#0f172a;
  }
  .hero p.lead {
    margin:0 0 18px 0;
    color:var(--muted);
    font-size:16px;
  }

  .ctas { display:flex; gap:12px; margin-top:14px; flex-wrap:wrap; }
  .btn { display:inline-block; padding:12px 18px; border-radius:10px; font-weight:700; text-decoration:none; cursor:pointer; }
  .btn-primary { background:var(--accent); color:white; box-shadow:0 8px 24px rgba(37,99,235,0.12); }
  .btn-ghost { background:transparent; color:#374151; border:1px solid #e6e9ee; }

  /* small info box on the right */
  .hero-info {
    background:var(--card-bg);
    padding:18px;
    border-radius:10px;
    box-shadow:var(--shadow);
    text-align:left;
  }
  .price { font-size:20px; font-weight:800; color:#0b63d8; }
  .muted { color:var(--muted); }

  /* features */
  .features {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
    margin-top:22px;
  }
  .feature {
    background:var(--card-bg);
    padding:16px;
    border-radius:10px;
    box-shadow:0 6px 18px rgba(16,24,40,0.04);
    text-align:left;
  }
  .feature h3 { margin:0 0 8px 0; font-size:16px; color:#0f172a; }
  .feature p { margin:0; color:var(--muted); font-size:14px; line-height:1.4; }

  /* benefits section */
  .benefits {
    display:flex;
    gap:20px;
    margin-top:28px;
    align-items:stretch;
  }

  .card {
    background:var(--card-bg);
    padding:20px;
    border-radius:12px;
    box-shadow:var(--shadow);
    flex:1;
  }
  .custom-green-btn {
  background-color: #04AA6D; /* A specific shade of green */
  color: white; /* White text color for contrast */
  border: none; /* Remove default border */
  /* You can add more styling as needed, like padding or hover effects */
  padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  cursor: pointer;
}

/* Optional: Add a hover effect */
.custom-green-btn:hover {
  background-color: #048a5d; /* Slightly darker green on hover */
}


  ul.bullets { padding-left:18px; color:var(--muted); }
  ul.bullets li { margin-bottom:8px; }

  /* responsive */
  @media (max-width:980px){
    .hero { grid-template-columns:1fr; }
    .features { grid-template-columns:repeat(2,1fr); }
    .benefits { flex-direction:column; }
  }

  @media (max-width:520px){
    .features { grid-template-columns:1fr; }
  }
</style>

<div class="home-wrap">

  <!-- HERO -->
  <section class="hero">
    <div class="hero-card">
      <h1>Unlock member-only content, tools & support</h1>
      <p class="lead">Join our membership to access premium videos, downloadable resources, and live events — all tailored to help you learn faster and grow with community support.</p>

      <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
        <a href="{{ route('register') }}" class="btn btn-primary">Join Now — Start 30-day Access</a>
        <a href="{{ route('login') }}" class="btn custom-green-btn">Already a member? Login</a>

      </div>

      <div class="features" style="margin-top:20px;">
        <div class="feature">
          <h3>Premium Video Lessons</h3>
          <p>High-quality, bite-sized videos you can watch on any device — organized into guided modules.</p>
        </div>

        <div class="feature">
          <h3>Curated Resources</h3>
          <p>Downloadable templates, transcripts, and cheat sheets created to save you time.</p>
        </div>

        <div class="feature">
          <h3>Member Community</h3>
          <p>Ask questions, share wins, and network in private member spaces and Q&A sessions.</p>
        </div>
      </div>
    </div>

    <aside class="hero-info" aria-hidden="false">
      <div style="display:flex;flex-direction:column;gap:12px;">
        <div>
          <div class="muted">Membership</div>
          <div class="price">₹{{ \App\Models\Setting::getValue('membership_price') ?? '299' }} <span style="font-size:13px;color:var(--muted);font-weight:600">/ 30 days</span></div>
        </div>

        <div>
          <div class="muted">Secure Payments</div>
          <div style="font-weight:700;">Razorpay</div>
        </div>

        <div>
          <div class="muted">Need help?</div>
          <div style="font-weight:700;"><a href="{{ route('profile') }}" style="color:var(--accent);text-decoration:none;">Contact Support</a></div>
        </div>

        <div style="margin-top:8px;">
          <small style="color:var(--muted);">Trusted by members — 30-day access & easy renewal.</small>
        </div>
      </div>
    </aside>
  </section>

  <!-- BENEFITS / DETAILS -->
  <section class="benefits">
    <div class="card">
      <h2 style="margin-top:0;">Why people love our membership</h2>
      <p style="color:var(--muted);">Our members get access to practical, high-impact content and community support — designed to deliver results quickly.</p>

      <ul class="bullets" style="margin-top:14px;">
        <li>Structured learning paths that remove guesswork</li>
        <li>Exclusive downloadable worksheets and templates</li>
        <li>Regular live Q&A sessions and accountability cohorts</li>
      </ul>
    </div>

    <div class="card">
      <h2 style="margin-top:0;">How it works</h2>
      <ol style="color:var(--muted); margin-top:10px;">
        <li>Create an account & verify your email</li>
        <li>Buy membership from your profile (secure Razorpay)</li>
        <li>Stream videos and download attachments</li>
      </ol>

      <div style="margin-top:14px;">
        <a href="{{ route('profile') }}" class="btn btn-ghost">Go to Profile</a>
        <a href="{{ route('videos.index') }}" class="btn btn-primary" style="margin-left:10px;">Explore Videos</a>
      </div>
    </div>
  </section>

</div>
<!-- TESTIMONIAL CAROUSEL -->
<section style="max-width:1100px;margin:32px auto 60px;padding:0 18px;">
  <h2 style="font-size:20px;margin-bottom:12px;color:#0f172a;">What our members say</h2>

  <div class="testimonial-wrap" style="position:relative; overflow:hidden; border-radius:12px; box-shadow:0 10px 30px rgba(16,24,40,0.06); background:#fff;">

    <!-- slides container -->
    <div class="testimonial-track" style="display:flex; transition:transform .45s ease; will-change:transform;">
      <!-- slide 1 -->
      <blockquote class="testimonial" style="min-width:100%; box-sizing:border-box; padding:28px; display:flex; gap:18px; align-items:flex-start;">
        <img src="https://i.pravatar.cc/96?img=12" alt="avatar" style="width:72px;height:72px;border-radius:12px;object-fit:cover;flex:0 0 72px;">
        <div>
          <p style="margin:0 0 8px 0; font-weight:700; color:#0f172a;">"The video lessons are short, clear and extremely helpful. I finished a course in a weekend."</p>
          <p style="margin:0;color:#6b7280;">— Priya S., Product Designer</p>
        </div>
      </blockquote>

      <!-- slide 2 -->
      <blockquote class="testimonial" style="min-width:100%; box-sizing:border-box; padding:28px; display:flex; gap:18px; align-items:flex-start;">
        <img src="https://i.pravatar.cc/96?img=5" alt="avatar" style="width:72px;height:72px;border-radius:12px;object-fit:cover;flex:0 0 72px;">
        <div>
          <p style="margin:0 0 8px 0; font-weight:700; color:#0f172a;">"Membership content gave me templates I actually used at work — huge time saver."</p>
          <p style="margin:0;color:#6b7280;">— Aditya R., Marketing Manager</p>
        </div>
      </blockquote>

      <!-- slide 3 -->
      <blockquote class="testimonial" style="min-width:100%; box-sizing:border-box; padding:28px; display:flex; gap:18px; align-items:flex-start;">
        <img src="https://i.pravatar.cc/96?img=8" alt="avatar" style="width:72px;height:72px;border-radius:12px;object-fit:cover;flex:0 0 72px;">
        <div>
          <p style="margin:0 0 8px 0; font-weight:700; color:#0f172a;">"Customer support was very quick and the invoice email was perfect for expense claims."</p>
          <p style="margin:0;color:#6b7280;">— Suman K., Freelancer</p>
        </div>
      </blockquote>
    </div>

    <!-- controls -->
    <button class="testi-prev" aria-label="Previous testimonial"
            style="position:absolute; left:12px; top:50%; transform:translateY(-50%); background:#fff; border:1px solid #e6e9ee; border-radius:10px; padding:8px 10px; cursor:pointer;">
      ‹
    </button>

    <button class="testi-next" aria-label="Next testimonial"
            style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:#2563eb; color:#fff; border:0; border-radius:10px; padding:8px 10px; cursor:pointer;">
      ›
    </button>

    <!-- indicators -->
    <div class="testi-dots" style="position:absolute; left:50%; transform:translateX(-50%); bottom:14px; display:flex; gap:8px;">
      <button class="dot active" data-index="0" aria-label="Slide 1" style="width:10px;height:10px;border-radius:50%;background:#2563eb;border:0;cursor:pointer;"></button>
      <button class="dot" data-index="1" aria-label="Slide 2" style="width:10px;height:10px;border-radius:50%;background:#e5e7eb;border:0;cursor:pointer;"></button>
      <button class="dot" data-index="2" aria-label="Slide 3" style="width:10px;height:10px;border-radius:50%;background:#e5e7eb;border:0;cursor:pointer;"></button>
    </div>
  </div>
</section>

<script>
(function(){
  const track = document.querySelector('.testimonial-track');
  const slides = Array.from(document.querySelectorAll('.testimonial'));
  const prev = document.querySelector('.testi-prev');
  const next = document.querySelector('.testi-next');
  const dots = Array.from(document.querySelectorAll('.dot'));
  let index = 0;
  let timer = null;
  const slideCount = slides.length;

  function goTo(i) {
    index = (i + slideCount) % slideCount;
    const offset = -index * 100;
    track.style.transform = 'translateX(' + offset + '%)';
    dots.forEach((d, idx) => d.style.background = (idx === index ? '#2563eb' : '#e5e7eb'));
  }

  function nextSlide() { goTo(index + 1); }
  function prevSlide() { goTo(index - 1); }

  // auto-rotate
  function startAuto() {
    stopAuto();
    timer = setInterval(nextSlide, 5000);
  }
  function stopAuto() {
    if (timer) { clearInterval(timer); timer = null; }
  }

  // events
  next.addEventListener('click', () => { nextSlide(); startAuto(); });
  prev.addEventListener('click', () => { prevSlide(); startAuto(); });
  dots.forEach(d => d.addEventListener('click', (e) => { goTo(parseInt(e.currentTarget.dataset.index)); startAuto(); }));

  // pause on hover / focus
  const wrap = document.querySelector('.testimonial-wrap');
  wrap.addEventListener('mouseenter', stopAuto);
  wrap.addEventListener('mouseleave', startAuto);
  wrap.addEventListener('focusin', stopAuto);
  wrap.addEventListener('focusout', startAuto);

  // keyboard accessibility
  wrap.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { next.click(); }
    if (e.key === 'ArrowLeft') { prev.click(); }
  });
  // make wrap focusable
  wrap.setAttribute('tabindex', '0');

  // init
  goTo(0);
  startAuto();
})();
</script>

@include('partials.footer')
