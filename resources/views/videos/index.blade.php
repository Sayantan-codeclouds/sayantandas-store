@section('title', 'Videos')
@include('partials.header')

<style>
/* Local page styles - move to global CSS if you prefer */
.account-container { max-width:1100px; margin:36px auto; padding:0 18px; }
.account-grid { display:grid; grid-template-columns: 260px 1fr; gap:28px; align-items:start; }

.card { background:#fff; border-radius:12px; padding:22px; box-shadow:0 10px 30px rgba(16,24,40,0.06); }
.card h1 { margin:0 0 12px; font-size:26px; color:#0f172a; }

/* controls */
.controls { display:flex; gap:12px; align-items:center; margin-bottom:18px; }
.search-input { flex:1; padding:10px 12px; border-radius:8px; border:1px solid #e6e9ee; font-size:14px; }

/* grid + cards */
.video-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(320px,1fr)); gap:20px; }

.video-card {
  background:#fff; border-radius:12px; box-shadow:0 8px 24px rgba(16,24,40,0.06);
  overflow:hidden; transition:transform .12s ease, box-shadow .12s ease;
}
.video-card:hover { transform:translateY(-4px); box-shadow:0 14px 40px rgba(16,24,40,0.08); }

.video-card-inner { padding:14px; display:flex; flex-direction:column; gap:10px; }
.video-title { font-size:16px; font-weight:700; color:#0f172a; }
.video-embed-wrapper { width:100%; border-radius:10px; overflow:hidden; background:#000; }
.video-embed-wrapper iframe,
.video-embed-wrapper video,
.video-embed-wrapper embed { display:block; width:100% !important; height:220px; border:0; }
.locked-placeholder { height:220px; display:flex; align-items:center; justify-content:center; color:#6b7280; background:#fafafa; border-radius:8px; border:1px dashed #e6e9ee; font-weight:600; }
.video-description { color:#475569; font-size:14px; margin:0; }

/* load more button */
.text-center { text-align:center; }
.btn { display:inline-block; padding:10px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600; }
.btn-primary { background:#2563eb; color:#fff; }

/* results summary */
.results-summary { margin-bottom:10px; color:#6b7280; font-size:13px; }

/* helper hidden class */
.hidden { display:none !important; }

/* responsive */
@media (max-width:880px) {
  .account-grid { grid-template-columns:1fr; }
}
</style>

<div class="account-container">
  <div class="account-grid">

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Main content --}}
    <main class="card">

      <h1>Videos</h1>

      {{-- Controls --}}
      <div class="controls">
          <input id="videoSearch" class="search-input" placeholder="Search videos by title or description (press Enter after search)..." type="search" aria-label="Search videos" />
      </div>

      {{-- membership inactive notice --}}
      @if(! $isActive)
        <div style="padding:12px;border:1px solid #f1c0c0;background:#fff8f8;border-radius:8px;margin-bottom:18px;">
            <strong>Access Restricted</strong> — Your membership is not active. <a href="{{ route('profile') }}">Buy membership</a>.
        </div>
      @endif

      {{-- Results summary --}}
      <div id="resultsSummary" class="results-summary">
          @if($videos->total() > 0)
            Showing {{ $videos->firstItem() ?? 0 }} - {{ $videos->lastItem() ?? 0 }} of {{ $videos->total() }} results
          @else
            No videos found.
          @endif
      </div>

      {{-- Grid --}}
      <div id="videoGrid" class="video-grid" aria-live="polite">
          @if($videos->count())
              @include('videos._video_cards', ['videos' => $videos, 'isActive' => $isActive])
          @else
              <div style="padding:22px;border-radius:8px;background:#fff;border:1px solid #f1f5f9;">
                  <p style="margin:0;color:#475569;">No videos are available yet.</p>
              </div>
          @endif
      </div>

      {{-- Load more / No more --}}
      <div class="text-center" style="margin-top:20px;">
          @if($videos->currentPage() < $videos->lastPage())
              <button id="loadMoreBtn" class="btn btn-primary" data-next-page="{{ $videos->currentPage() + 1 }}" aria-label="Load more videos">Load more</button>
          @else
              <div style="margin-top:18px;color:#666;">No more videos.</div>
          @endif
      </div>

      {{-- removed server-side links() (we use Load more) --}}
    </main>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const grid = document.getElementById('videoGrid');
    const loadBtn = document.getElementById('loadMoreBtn');
    const searchInput = document.getElementById('videoSearch');
    const resultsSummary = document.getElementById('resultsSummary');

    // helper to append only .video-card nodes
    function appendCardsFromHtml(html) {
        const temp = document.createElement('div');
        temp.innerHTML = html;
        const newCards = temp.querySelectorAll('.video-card');
        newCards.forEach(node => grid.appendChild(node));
        return newCards.length;
    }

    // update summary text (best-effort)
    function updateResultsSummary(first, last, total) {
        if (!resultsSummary) return;
        if (total === 0) {
            resultsSummary.textContent = 'No videos found.';
        } else {
            resultsSummary.textContent = `Showing ${first} - ${last} of ${total} results`;
        }
    }

    // LOAD MORE (AJAX)
    if (loadBtn) {
        loadBtn.addEventListener('click', function(){
            const button = this;
            const nextPage = button.getAttribute('data-next-page');
            if (!nextPage) return;

            button.disabled = true;
            const originalText = button.textContent;
            button.textContent = 'Loading...';

            const url = new URL(window.location.href);
            url.searchParams.set('page', nextPage);

            fetch(url.toString(), { headers:{ 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(r => r.json())
            .then(data => {
                if (data.ok && data.html) {
                    const added = appendCardsFromHtml(data.html);

                    // update results summary if server sent helpful info
                    if (data.total && data.first && data.last) {
                        updateResultsSummary(data.first, data.last, data.total);
                    } else {
                        // best-effort: increase last by 'added' using visible summary
                        const parts = (resultsSummary?.textContent || '').match(/Showing\s+(\d+)\s*-\s*(\d+)\s*of\s*(\d+)/i);
                        if (parts) {
                            const first = parseInt(parts[1],10);
                            const prevLast = parseInt(parts[2],10);
                            const total = parseInt(parts[3],10);
                            const newLast = Math.min(prevLast + added, total);
                            updateResultsSummary(first, newLast, total);
                        }
                    }

                    if (data.next_page) {
                        button.setAttribute('data-next-page', data.next_page);
                        button.disabled = false;
                        button.textContent = originalText;
                    } else {
                        button.remove();
                    }
                } else {
                    button.disabled = false;
                    button.textContent = originalText;
                }
            })
            .catch(err => {
                console.error(err);
                button.disabled = false;
                button.textContent = originalText;
                alert('Could not load more videos. Try again.');
            });
        });
    }

    // CLIENT-SIDE SEARCH for loaded cards
    function clientFilter(q) {
        const cards = grid.querySelectorAll('.video-card');
        if (!q) {
            cards.forEach(c => c.classList.remove('hidden'));
            return;
        }
        cards.forEach(card => {
            const title = (card.getAttribute('data-title') || '').toLowerCase();
            const desc  = (card.getAttribute('data-desc') || '').toLowerCase();
            if (title.includes(q) || desc.includes(q)) card.classList.remove('hidden');
            else card.classList.add('hidden');
        });
    }

    // On input -> client-side filter
    searchInput.addEventListener('input', function(e){
        const q = this.value.trim().toLowerCase();
        clientFilter(q);
    });

    // On Enter -> do server-side search (replace grid, reset pagination)
    searchInput.addEventListener('keydown', function(e){
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const q = this.value.trim();
        // early return if empty -> reset client filter
        if (!q) {
            clientFilter('');
            return;
        }

        // build url with search param and remove page
        const url = new URL(window.location.href);
        url.searchParams.set('search', q);
        url.searchParams.delete('page');

        // simple UI feedback
        const prevLoadText = loadBtn ? loadBtn.textContent : null;
        if (loadBtn) { loadBtn.disabled = true; loadBtn.textContent = 'Searching...'; }

        fetch(url.toString(), { headers:{ 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                // replace grid
                grid.innerHTML = data.html || '';
                // update results and load-more button
                if (data.next_page) {
                    if (loadBtn) {
                        loadBtn.setAttribute('data-next-page', data.next_page);
                        loadBtn.disabled = false;
                        loadBtn.textContent = 'Load more';
                    }
                } else {
                    loadBtn?.remove();
                }
                if (data.total) updateResultsSummary(data.first, data.last, data.total);
            } else {
                alert('Search failed on server.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Search error.');
        })
        .finally(() => {
            if (loadBtn && prevLoadText) { loadBtn.disabled = false; loadBtn.textContent = prevLoadText; }
        });
    });

});
</script>

@include('partials.footer')
