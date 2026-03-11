/* SEO Analyzer Pro — Main JavaScript (Fixed) */

const App = (() => {
  let currentData = null;

  const $ = (s, ctx = document) => ctx.querySelector(s);
  const $$ = (s, ctx = document) => [...ctx.querySelectorAll(s)];

  const form      = $('#analyzeForm');
  const urlInput  = $('#urlInput');
  const heroSec   = $('#heroSection');
  const loadSec   = $('#loadingSection');
  const resSec    = $('#resultsSection');

  function init() {
    if (!form) return;
    form.addEventListener('submit', onSubmit);
    loadHistory();
    loadStats();
    initTabs();

    $('#newAnalysisBtn')?.addEventListener('click', showHero);

    document.addEventListener('click', e => {
      if (e.target.closest('.history-analyze-btn')) {
        const url = e.target.closest('.history-analyze-btn').dataset.url;
        urlInput.value = url;
        showHero();
        setTimeout(() => form.dispatchEvent(new Event('submit')), 150);
      }
      if (e.target.closest('.history-delete-btn')) {
        const id  = e.target.closest('.history-delete-btn').dataset.id;
        const row = e.target.closest('tr');
        deleteRecord(id, row);
      }
    });
  }

  // ── Submit ────────────────────────────────────────────────
  async function onSubmit(e) {
    e.preventDefault();
    const url = urlInput.value.trim();
    if (!url) { showToast('Please enter a URL.', 'error'); return; }

    console.log('🚀 Analysis started for URL:', url);
    showLoading();
    animateLoadingSteps();

    try {
      const fd = new FormData();
      fd.append('url', url);

      console.log('📤 Sending request to analyze.php...');
      const res = await fetch('analyze.php', { method: 'POST', body: fd });

      const rawText = await res.text();
      console.log('📥 Response received:', rawText.substring(0, 200) + (rawText.length > 200 ? '...' : ''));

      let json;
      try {
        json = JSON.parse(rawText);
        console.log('✅ JSON parsed successfully');
      } catch (parseErr) {
        console.error('❌ JSON parse error. Raw response:', rawText);
        showToast('Server returned invalid response. Check PHP error logs.', 'error');
        showHero();
        return;
      }

      if (json.error) {
        console.error('❌ Server error:', json.error);
        showToast(json.error, 'error');
        showHero();
        return;
      }

      if (!json.success || !json.data) {
        console.error('❌ Unexpected response structure:', json);
        showToast('Unexpected response from server.', 'error');
        showHero();
        return;
      }

      console.log('📊 Analysis data received:', json.data);
      currentData = json.data;
      renderResults(json.data);
      showResults();
      console.log('Loading history and stats...');
      loadHistory();
      loadStats();
      console.log('✅ Analysis complete!');

    } catch (err) {
      console.error('❌ Fetch error:', err);
      showToast('Network error: ' + err.message, 'error');
      showHero();
    }
  }

  // ── Loading Steps ─────────────────────────────────────────
  function animateLoadingSteps() {
    const steps = $$('.loading-steps li');
    let i = 0;
    const tick = () => {
      if (i > 0) steps[i-1].classList.replace('active', 'done');
      if (i < steps.length) {
        steps[i].classList.add('active');
        i++;
        setTimeout(tick, 800 + Math.random() * 500);
      }
    };
    steps.forEach(s => s.className = '');
    tick();
  }

  // ── Render All ────────────────────────────────────────────
  function renderResults(d) {
    try { renderScoreHero(d);   } catch(e){ console.error('renderScoreHero:', e); }
    try { renderStatCards(d);   } catch(e){ console.error('renderStatCards:', e); }
    try { renderMeta(d);        } catch(e){ console.error('renderMeta:', e); }
    try { renderHeadings(d.headings); } catch(e){ console.error('renderHeadings:', e); }
    try { renderImages(d.images, d.links); } catch(e){ console.error('renderImages:', e); }
    try { renderTechnical(d);   } catch(e){ console.error('renderTechnical:', e); }
    try { renderIssues(d.issues); } catch(e){ console.error('renderIssues:', e); }
    try { renderKeywords(d.keywords); } catch(e){ console.error('renderKeywords:', e); }
    try { renderBreakdown(d.score_breakdown); } catch(e){ console.error('renderBreakdown:', e); }
  }

  function renderScoreHero(d) {
    const score   = parseInt(d.overall_score) || 0;
    const color   = scoreColor(score);
    const grade   = scoreGrade(score);
    const circumf = 345;
    const offset  = circumf - (score / 100) * circumf;

    setText('#scoreNum', score);
    const ring = $('#scoreRingFill');
    if (ring) {
      ring.style.stroke = color;
      setTimeout(() => { ring.style.strokeDashoffset = offset; }, 80);
    }
    const gradeEl = $('#scoreGrade');
    if (gradeEl) { gradeEl.textContent = grade; gradeEl.className = `score-grade grade-${grade}`; }

    const urlEl = $('#resultUrl');
    if (urlEl) { urlEl.textContent = d.url; urlEl.href = d.url; }

    setText('#resultTime',  (d.load_time_ms || 0) + 'ms');
    setText('#resultSize',  (d.page_size_kb  || 0) + ' KB');
    setText('#resultWords', (d.word_count    || 0).toLocaleString());

    setTimeout(() => animateCounter($('#scoreNum'), 0, score, 1200), 100);
  }

  function renderStatCards(d) {
    const h = d.headings || {};
    const h1 = (h.h1 || {}).count || 0;
    const h2 = (h.h2 || {}).count || 0;

    setStatVal('statH1',    h1,  h1 === 1 ? '#00e5a0' : '#ff4757');
    setStatVal('statH2',    h2,  '#3d9cf0');
    setStatVal('statImgs',  (d.images || {}).total       || 0, '#ffc107');
    setStatVal('statNoAlt', (d.images || {}).without_alt || 0,
                             ((d.images || {}).without_alt || 0) > 0 ? '#ff4757' : '#00e5a0');
    setStatVal('statIL',    (d.links  || {}).internal || 0, '#3d9cf0');
    setStatVal('statEL',    (d.links  || {}).external || 0, '#8899aa');
  }

  function setStatVal(id, val, color) {
    const el = $(`#${id}`);
    if (!el) return;
    const v = el.querySelector('.stat-val');
    if (v) { v.textContent = val; v.style.color = color; }
  }

  function renderMeta(d) {
    // Safe string access — never crash on null/undefined
    const title = d.page_title        || '';
    const desc  = d.meta_description  || '';

    setText('#metaTitle',     title    || '(not set)');
    setText('#metaDesc',      desc     || '(not set)');
    setText('#metaKW',        d.meta_keywords   || '(not set)');
    setText('#metaCanonical', d.canonical_url   || '(not set)');
    setText('#metaRobots',    d.robots_meta     || '(not set)');
    setText('#metaViewport',  d.viewport_meta   || '(not set)');
    setText('#metaOGTitle',   d.og_title        || '(not set)');
    setText('#metaOGDesc',    d.og_description  || '(not set)');
    setText('#metaOGImage',   d.og_image        || '(not set)');

    // Title length bar
    const tLen = title.length;
    const tBar = $('#titleLenBar');
    if (tBar) {
      tBar.style.width      = Math.min(100, (tLen / 60) * 100) + '%';
      tBar.style.background = (tLen >= 30 && tLen <= 60) ? '#00e5a0' : '#ffc107';
    }
    setText('#titleLenText', tLen + ' / 60');

    // Desc length bar
    const dLen = desc.length;
    const dBar = $('#descLenBar');
    if (dBar) {
      dBar.style.width      = Math.min(100, (dLen / 160) * 100) + '%';
      dBar.style.background = (dLen >= 70 && dLen <= 160) ? '#00e5a0' : '#ffc107';
    }
    setText('#descLenText', dLen + ' / 160');

    // Chips
    renderChip('#chipHTTPS',   d.https_enabled,        'HTTPS');
    renderChip('#chipViewport',!!d.viewport_meta,       'Viewport');
    renderChip('#chipCanon',   !!d.canonical_url,       'Canonical');
    renderChip('#chipOG',      !!d.og_title,            'Open Graph');
    renderChip('#chipSchema',  !!d.schema_markup,       'Schema');
    renderChip('#chipSitemap', !!d.sitemap_found,       'Sitemap');
    renderChip('#chipRobots',  !!d.robots_txt_found,    'Robots.txt');
  }

  function renderChip(selector, val, label) {
    const el = $(selector);
    if (!el) return;
    el.textContent = (val ? '✓ ' : '✕ ') + label;
    el.className   = 'tag-chip ' + (val ? 'present' : 'missing');
  }

  function renderHeadings(h) {
    const container = $('#headingsList');
    if (!container || !h) return;
    let html = '<ul class="heading-tree">';
    for (let i = 1; i <= 6; i++) {
      const data = h[`h${i}`];
      if (!data || data.count === 0) continue;
      (data.texts || []).slice(0, 5).forEach(t => {
        html += `<li class="h${i}-item"><span class="htag">H${i}</span>${escHtml(String(t).substring(0, 90))}</li>`;
      });
      if ((data.texts || []).length > 5) {
        html += `<li class="h${i}-item" style="color:var(--text-muted);font-style:italic;">…and ${data.texts.length - 5} more</li>`;
      }
    }
    html += '</ul>';
    container.innerHTML = html;
  }

  function renderImages(imgs, links) {
    imgs  = imgs  || { total: 0, without_alt: 0 };
    links = links || { internal: 0, external: 0 };
    setText('#imgTotal',   imgs.total);
    setText('#imgNoAlt',   imgs.without_alt);
    setText('#imgWithAlt', imgs.total - imgs.without_alt);
    setText('#linksInt',   links.internal);
    setText('#linksExt',   links.external);
    setText('#linksTotal', links.internal + links.external);
  }

  function renderTechnical(d) {
    const lt    = parseInt(d.load_time_ms) || 0;
    const ltPct = Math.min(100, (lt / 5000) * 100);
    const bar   = $('#speedBarFill');
    if (bar) {
      bar.style.width      = ltPct + '%';
      bar.style.background = lt < 1000 ? '#00e5a0' : lt < 2500 ? '#ffc107' : '#ff4757';
    }
    setText('#speedVal',    lt + ' ms');
    setText('#pageSizeVal', (d.page_size_kb || 0) + ' KB');
    setText('#wordCountVal',(d.word_count   || 0).toLocaleString());
  }

  function renderIssues(issues) {
    if (!issues || !Array.isArray(issues)) return;
    const container = $('#issuesList');
    if (!container) return;

    const errors   = issues.filter(i => i.type === 'error');
    const warnings = issues.filter(i => i.type === 'warning');
    const successes= issues.filter(i => i.type === 'success');

    setText('#issueCountE', errors.length);
    setText('#issueCountW', warnings.length);
    setText('#issueCountS', successes.length);

    const sorted = [...errors, ...warnings, ...successes];
    container.innerHTML = sorted.map(issue => {
      const icon = issue.type === 'error' ? '✕' : issue.type === 'warning' ? '!' : '✓';
      return `
        <div class="issue-item issue-${issue.type}">
          <div class="issue-icon">${icon}</div>
          <div>
            <div class="issue-category">${escHtml(issue.category || '')}</div>
            <div>${escHtml(issue.msg || '')}</div>
          </div>
        </div>`;
    }).join('');
  }

  function renderKeywords(kws) {
    const tbody = $('#kwTableBody');
    if (!tbody) return;
    if (!kws || kws.length === 0) {
      tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px">No keyword data available.</td></tr>';
      return;
    }
    const maxFreq = kws[0].frequency || 1;
    tbody.innerHTML = kws.map((k, i) => `
      <tr>
        <td>${i + 1}</td>
        <td class="mono text-accent">${escHtml(k.keyword || '')}</td>
        <td>${k.frequency || 0}</td>
        <td>
          <div style="display:flex;align-items:center;gap:8px;">
            <div class="density-bar" style="flex:1">
              <div class="density-fill" style="width:${((k.frequency||0)/maxFreq)*100}%"></div>
            </div>
            <span class="mono" style="font-size:.75rem;color:var(--text-muted)">${k.density || 0}%</span>
          </div>
        </td>
      </tr>`).join('');
  }

  function renderBreakdown(bd) {
    const container = $('#breakdownList');
    if (!container || !bd) return;
    const colors = { good: '#00e5a0', medium: '#ffc107', poor: '#ff4757' };
    container.innerHTML = Object.entries(bd).map(([name, v]) => {
      const pct = v.max > 0 ? (v.score / v.max) * 100 : 0;
      const col = pct >= 70 ? colors.good : pct >= 40 ? colors.medium : colors.poor;
      return `
        <div class="breakdown-item">
          <div class="breakdown-label">
            <span class="name">${escHtml(name)}</span>
            <span class="pts">${v.score}/${v.max}</span>
          </div>
          <div class="breakdown-bar">
            <div class="breakdown-fill" style="width:${pct}%;background:${col}"></div>
          </div>
        </div>`;
    }).join('');
  }

  // ── History ───────────────────────────────────────────────
  async function loadHistory() {
    try {
      const res  = await fetch('history.php?action=list');
      const text = await res.text();
      let json;
      try { json = JSON.parse(text); } catch(e) { console.error('History JSON error:', text); return; }

      console.log('✅ History data loaded:', json);
      if (!json.success) {
        console.error('❌ History endpoint error:', json.error);
        return;
      }
      const tbody = $('#historyTableBody');
      if (!tbody) {
        console.error('❌ historyTableBody element not found');
        return;
      }

      if (!json.data || json.data.length === 0) {
        console.log('ℹ️  No history data available');
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:30px">No analyses yet. Run your first scan!</td></tr>';
        return;
      }

      console.log('📊 Rendering ' + json.data.length + ' history records');
      tbody.innerHTML = json.data.map((row, idx) => {
        const score = parseInt(row.overall_score) || 0;
        const color = scoreColor(score);
        const date  = new Date(row.analyzed_at).toLocaleString('en-US', { month:'short', day:'numeric', hour:'2-digit', minute:'2-digit' });
        return `
          <tr>
            <td><span class="url-cell" title="${escHtml(row.url)}">${escHtml(row.url)}</span></td>
            <td style="color:var(--text-muted);font-size:.8rem;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${escHtml(row.page_title || '—')}</td>
            <td><span class="score-badge" style="background:${color}22;color:${color};border:1px solid ${color}55">${score}</span></td>
            <td class="mono" style="font-size:.78rem;color:var(--text-muted)">${row.load_time_ms}ms</td>
            <td class="mono" style="font-size:.78rem;color:var(--text-muted)">${parseInt(row.word_count||0).toLocaleString()}</td>
            <td style="color:var(--text-muted);font-size:.75rem">${date}</td>
            <td>
              <button class="btn-sm-custom history-analyze-btn" data-url="${escHtml(row.url)}">Re-scan</button>
              &nbsp;
              <button class="btn-danger-sm history-delete-btn" data-id="${row.id}">✕</button>
            </td>
          </tr>`;
      }).join('');
    } catch(err) {
      console.error('loadHistory error:', err);
    }
  }

  async function loadStats() {
    try {
      console.log('📈 Fetching stats from history.php?action=stats');
      const res  = await fetch('history.php?action=stats');
      const text = await res.text();
      let json;
      try { json = JSON.parse(text); } catch(e) { console.error('Stats JSON error:', text); return; }

      console.log('✅ Stats received:', json);
      if (!json.success || !json.data) {
        console.error('❌ Stats error:', json.error);
        return;
      }
      const s = json.data;
      setText('#statTotalAnalyses', s.total_analyses || 0);
      setText('#statAvgScore',      s.avg_score      || 0);
      setText('#statAvgLoad',       (s.avg_load_time || 0) + 'ms');
      setText('#statHTTPS',         (s.https_percent || 0) + '%');
      console.log('✅ Stats updated in UI');
    } catch(err) {
      console.error('loadStats error:', err);
    }
  }

  async function deleteRecord(id, row) {
    try {
      await fetch(`history.php?action=delete&id=${id}`);
      row?.remove();
      loadStats();
    } catch(e) {}
  }

  // ── Tabs ──────────────────────────────────────────────────
  function initTabs() {
    $$('.tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const tabGroup = btn.closest('[data-tabs]') || btn.closest('.section-card');
        const target   = btn.dataset.tab;
        $$('.tab-btn', tabGroup || document).forEach(b => b.classList.remove('active'));
        $$('.tab-pane', tabGroup || document).forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        const targetPane = $(`#${target}`);
        if (targetPane) {
          targetPane.classList.add('active');
          console.log('📑 Tab switched to:', target);
        }
      });
    });
  }

  // ── Section Visibility ────────────────────────────────────
  function showHero() {
    console.log('📍 Showing: Hero Section');
    if (heroSec) heroSec.style.display = '';
    if (loadSec) loadSec.style.display = 'none';
    if (resSec)  resSec.style.display  = 'none';
  }
  function showLoading() {
    console.log('⏳ Showing: Loading Section');
    if (heroSec) heroSec.style.display = 'none';
    if (loadSec) loadSec.style.display = '';
    if (resSec)  resSec.style.display  = 'none';
  }
  function showResults() {
    console.log('✨ Showing: Results Section');
    if (heroSec) heroSec.style.display = 'none';
    if (loadSec) loadSec.style.display = 'none';
    if (resSec) {
      resSec.style.display  = 'block';
      resSec.style.visibility = 'visible';
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // ── Utilities ─────────────────────────────────────────────
  function scoreColor(s) {
    if (s >= 80) return '#00e5a0';
    if (s >= 60) return '#3d9cf0';
    if (s >= 40) return '#ffc107';
    return '#ff4757';
  }
  function scoreGrade(s) {
    if (s >= 80) return 'A';
    if (s >= 60) return 'B';
    if (s >= 40) return 'C';
    return 'D';
  }
  function setText(selector, val) {
    const el = $(selector);
    if (el) el.textContent = val ?? '';
  }
  function escHtml(s) {
    return String(s ?? '')
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }
  function animateCounter(el, from, to, duration) {
    if (!el) return;
    const start = performance.now();
    const tick  = now => {
      const prog = Math.min(1, (now - start) / duration);
      const ease = 1 - Math.pow(1 - prog, 4);
      el.textContent = Math.round(from + (to - from) * ease);
      if (prog < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }
  function showToast(msg, type = 'info') {
    let cont = document.querySelector('.toast-container');
    if (!cont) {
      cont = document.createElement('div');
      cont.className = 'toast-container';
      document.body.appendChild(cont);
    }
    const t = document.createElement('div');
    t.className   = `toast-msg ${type}`;
    t.textContent = msg;
    cont.appendChild(t);
    setTimeout(() => t.remove(), 5000);
  }

  return { init };
})();

document.addEventListener('DOMContentLoaded', App.init);
