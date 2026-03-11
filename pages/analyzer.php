<!-- Analyzer Page -->
<section class="py-5">
  <div class="container-lg">
    <!-- Search Form -->
    <div class="row mb-5">
      <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-lg rounded-lg p-5 bg-gradient-primary">
          <h2 class="text-white fw-bold mb-4 text-center">SEO Analysis Tool</h2>
          <form id="analyzeForm" class="row g-3">
            <div class="col-12">
              <label class="form-label text-white fw-bold">Enter Website URL</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text bg-white border-0">
                  <i class="fas fa-globe"></i>
                </span>
                <input 
                  type="text" 
                  id="urlInput" 
                  class="form-control border-0 fs-5" 
                  placeholder="https://example.com" 
                  autocomplete="off"
                  required
                >
                <button class="btn btn-primary fw-bold" type="submit" id="analyzeBtn">
                  <i class="fas fa-search"></i> Analyze
                </button>
              </div>
              <small class="text-white d-block mt-2">Try: wikipedia.org • github.com • bbc.com</small>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Loading Section -->
    <div id="loadingSection" style="display: none;" class="text-center py-5">
      <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
      </div>
      <h4 class="text-primary fw-bold">Analyzing Website...</h4>
      <p class="text-muted">Please wait while we scan your website</p>
      <div class="mt-3">
        <div class="progress" style="height: 20px;">
          <div id="loadingProgress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
        </div>
      </div>
    </div>

    <!-- Results Section -->
    <div id="resultsSection" style="display: none;">
      <!-- Score Card -->
      <div class="row mb-4">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <div class="card border-0 shadow-lg rounded-lg h-100 overflow-hidden">
            <div class="bg-primary text-white p-5 text-center">
              <div class="display-4 fw-bold mb-2" id="scoreNum">0</div>
              <div class="fs-5">SEO Score</div>
              <div class="mt-3">
                <span id="scoreGrade" class="badge bg-light text-dark fs-6 py-2 px-3">—</span>
              </div>
            </div>
            <div class="card-body">
              <div class="row g-3 text-center">
                <div class="col-6">
                  <div>
                    <small class="text-muted d-block">Load Time</small>
                    <strong id="resultTime" class="text-primary">—</strong>
                  </div>
                </div>
                <div class="col-6">
                  <div>
                    <small class="text-muted d-block">Page Size</small>
                    <strong id="resultSize" class="text-primary">—</strong>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="card border-0 shadow-lg rounded-lg h-100">
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary mb-3">
                <i class="fas fa-link"></i> Website URL
              </h5>
              <p class="mb-3">
                <a id="resultUrl" href="#" target="_blank" class="text-decoration-none text-primary fw-bold">—</a>
              </p>
              <hr>
              <h5 class="card-title fw-bold text-primary mb-3">
                <i class="fas fa-shield-alt"></i> SEO Signals
              </h5>
              <div class="d-flex flex-wrap gap-2" id="signalsContainer">
                <!-- Populated by JS -->
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <div class="card border-0 shadow-lg rounded-lg">
        <ul class="nav nav-tabs nav-fill" role="tablist" style="border-bottom: none;">
          <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="tabMeta-tab" data-bs-toggle="tab" data-bs-target="#tabMeta" type="button" role="tab">
              <i class="fas fa-tag"></i> Meta Tags
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="tabStats-tab" data-bs-toggle="tab" data-bs-target="#tabStats" type="button" role="tab">
              <i class="fas fa-chart-bar"></i> Statistics
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="tabIssues-tab" data-bs-toggle="tab" data-bs-target="#tabIssues" type="button" role="tab">
              <i class="fas fa-exclamation-circle"></i> Issues
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="tabKeywords-tab" data-bs-toggle="tab" data-bs-target="#tabKeywords" type="button" role="tab">
              <i class="fas fa-key"></i> Keywords
            </button>
          </li>
        </ul>

        <div class="tab-content p-4">
          <!-- Meta Tags Tab -->
          <div class="tab-pane fade show active" id="tabMeta" role="tabpanel">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label fw-bold text-primary small">Page Title</label>
                  <input type="text" class="form-control" id="metaTitle" readonly>
                  <small class="text-muted">Length: <span id="titleLenText">0</span>/60</small>
                  <div class="progress mt-1" style="height: 5px;">
                    <div class="progress-bar bg-primary" role="progressbar" id="titleLenBar" style="width: 0%"></div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label fw-bold text-primary small">Meta Description</label>
                  <input type="text" class="form-control" id="metaDesc" readonly>
                  <small class="text-muted">Length: <span id="descLenText">0</span>/160</small>
                  <div class="progress mt-1" style="height: 5px;">
                    <div class="progress-bar bg-primary" role="progressbar" id="descLenBar" style="width: 0%"></div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label fw-bold text-primary small">Canonical URL</label>
                  <input type="text" class="form-control" id="metaCanonical" readonly>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label fw-bold text-primary small">Keywords</label>
                  <input type="text" class="form-control" id="metaKW" readonly>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label fw-bold text-primary small">Robots Meta</label>
                  <input type="text" class="form-control" id="metaRobots" readonly>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label fw-bold text-primary small">Viewport</label>
                  <input type="text" class="form-control" id="metaViewport" readonly>
                </div>
              </div>
              <div class="col-md-4">
                <div class="mb-3">
                  <label class="form-label fw-bold text-primary small">Schema Markup</label>
                  <input type="text" class="form-control" id="metaSchema" readonly>
                </div>
              </div>
            </div>
          </div>

          <!-- Statistics Tab -->
          <div class="tab-pane fade" id="tabStats" role="tabpanel">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="card bg-light border-0">
                  <div class="card-body text-center">
                    <h3 id="statH1" class="text-primary fw-bold">0</h3>
                    <p class="text-muted mb-0">H1 Tags</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card bg-light border-0">
                  <div class="card-body text-center">
                    <h3 id="statH2" class="text-primary fw-bold">0</h3>
                    <p class="text-muted mb-0">H2 Tags</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card bg-light border-0">
                  <div class="card-body text-center">
                    <h3 id="statImages" class="text-primary fw-bold">0</h3>
                    <p class="text-muted mb-0">Total Images</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card bg-light border-0">
                  <div class="card-body text-center">
                    <h3 id="statNoAlt" class="text-danger fw-bold">0</h3>
                    <p class="text-muted mb-0">Missing Alt Text</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card bg-light border-0">
                  <div class="card-body text-center">
                    <h3 id="statLinks" class="text-primary fw-bold">0</h3>
                    <p class="text-muted mb-0">Total Links</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card bg-light border-0">
                  <div class="card-body text-center">
                    <h3 id="statWords" class="text-primary fw-bold">0</h3>
                    <p class="text-muted mb-0">Word Count</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Issues Tab -->
          <div class="tab-pane fade" id="tabIssues" role="tabpanel">
            <div class="mb-4">
              <div class="row g-3 text-center mb-4">
                <div class="col-md-4">
                  <div class="card bg-danger bg-opacity-10 border-danger">
                    <div class="card-body">
                      <h4 id="issueCountE" class="text-danger fw-bold">0</h4>
                      <p class="text-muted mb-0">Errors</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card bg-warning bg-opacity-10 border-warning">
                    <div class="card-body">
                      <h4 id="issueCountW" class="text-warning fw-bold">0</h4>
                      <p class="text-muted mb-0">Warnings</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card bg-success bg-opacity-10 border-success">
                    <div class="card-body">
                      <h4 id="issueCountS" class="text-success fw-bold">0</h4>
                      <p class="text-muted mb-0">Passed</p>
                    </div>
                  </div>
                </div>
              </div>
              <div id="issuesList" class="row g-3">
                <!-- Populated by JS -->
              </div>
            </div>
          </div>

          <!-- Keywords Tab -->
          <div class="tab-pane fade" id="tabKeywords" role="tabpanel">
            <div class="table-responsive">
              <table class="table table-hover">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>Keyword</th>
                    <th>Frequency</th>
                    <th>Density</th>
                  </tr>
                </thead>
                <tbody id="kwTableBody">
                  <tr><td colspan="4" class="text-center text-muted py-4">Run an analysis to see keywords</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- New Analysis Button -->
      <div class="text-center mt-5">
        <button class="btn btn-primary btn-lg px-5" onclick="location.reload()">
          <i class="fas fa-redo"></i> Analyze Another Site
        </button>
      </div>
    </div>
  </div>
</section>

<style>
.bg-gradient-primary {
  background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
}

.rounded-lg {
  border-radius: 12px !important;
}
</style>

<script>
const App = {
  init() {
    const form = document.getElementById('analyzeForm');
    if (form) form.addEventListener('submit', (e) => this.onSubmit(e));
  },

  async onSubmit(e) {
    e.preventDefault();
    const url = document.getElementById('urlInput').value.trim();
    if (!url) {
      alert('Please enter a URL');
      return;
    }

    this.showLoading();

    try {
      const fd = new FormData();
      fd.append('url', url);

      const res = await fetch('analyze.php', { method: 'POST', body: fd });
      const json = await res.json();

      if (json.error) {
        alert('Error: ' + json.error);
        location.reload();
        return;
      }

      if (json.success && json.data) {
        this.displayResults(json.data);
        this.showResults();
      }
    } catch (err) {
      console.error('Error:', err);
      alert('Failed to analyze: ' + err.message);
      location.reload();
    }
  },

  displayResults(data) {
    // Score
    const score = parseInt(data.overall_score) || 0;
    document.getElementById('scoreNum').textContent = score;
    document.getElementById('scoreGrade').textContent = this.getGrade(score);
    document.getElementById('scoreGrade').className = 'badge py-2 px-3 fs-6 ' + this.getGradeClass(score);

    // URL and details
    document.getElementById('resultUrl').textContent = data.url;
    document.getElementById('resultUrl').href = data.url;
    document.getElementById('resultTime').textContent = (data.load_time_ms || 0) + 'ms';
    document.getElementById('resultSize').textContent = (data.page_size_kb || 0) + ' KB';

    // Signals
    const signals = [
      { id: 'https_enabled', label: 'HTTPS', icon: 'fa-lock' },
      { id: 'viewport_meta', label: 'Viewport', icon: 'fa-mobile' },
      { id: 'canonical_url', label: 'Canonical', icon: 'fa-compass' },
      { id: 'og_title', label: 'OG Tags', icon: 'fa-share' },
      { id: 'schema_markup', label: 'Schema', icon: 'fa-code' },
      { id: 'sitemap_found', label: 'Sitemap', icon: 'fa-sitemap' },
      { id: 'robots_txt_found', label: 'Robots.txt', icon: 'fa-robot' },
    ];
    
    let signalsHtml = '';
    signals.forEach(sig => {
      const hasValue = data[sig.id];
      const badgeClass = hasValue ? 'bg-success' : 'bg-secondary';
      const icon = hasValue ? 'fa-check' : 'fa-times';
      signalsHtml += `
        <span class="badge ${badgeClass}">
          <i class="fas ${icon}"></i> ${sig.label}
        </span>
      `;
    });
    document.getElementById('signalsContainer').innerHTML = signalsHtml;

    // Meta Tags
    document.getElementById('metaTitle').value = data.page_title || '(Not set)';
    this.updateLengthBar('titleLen', data.page_title, 60);
    
    document.getElementById('metaDesc').value = data.meta_description || '(Not set)';
    this.updateLengthBar('descLen', data.meta_description, 160);
    
    document.getElementById('metaCanonical').value = data.canonical_url || '(Not set)';
    document.getElementById('metaKW').value = data.meta_keywords || '(Not set)';
    document.getElementById('metaRobots').value = data.robots_meta || '(Not set)';
    document.getElementById('metaViewport').value = data.viewport_meta || '(Not set)';
    document.getElementById('metaSchema').value = data.schema_markup ? 'Yes' : 'No';

    // Statistics
    const headings = data.headings || {};
    document.getElementById('statH1').textContent = (headings.h1 || {}).count || 0;
    document.getElementById('statH2').textContent = (headings.h2 || {}).count || 0;
    const imgs = data.images || {};
    document.getElementById('statImages').textContent = imgs.total || 0;
    document.getElementById('statNoAlt').textContent = imgs.without_alt || 0;
    const links = data.links || {};
    document.getElementById('statLinks').textContent = (links.internal || 0) + (links.external || 0);
    document.getElementById('statWords').textContent = (data.word_count || 0).toLocaleString();

    // Issues
    const issues = data.issues || [];
    const errors = issues.filter(i => i.type === 'error');
    const warnings = issues.filter(i => i.type === 'warning');
    const successes = issues.filter(i => i.type === 'success');
    
    document.getElementById('issueCountE').textContent = errors.length;
    document.getElementById('issueCountW').textContent = warnings.length;
    document.getElementById('issueCountS').textContent = successes.length;

    let issuesHtml = '';
    [...errors, ...warnings, ...successes].forEach(issue => {
      const typeClass = issue.type === 'error' ? 'danger' : issue.type === 'warning' ? 'warning' : 'success';
      const icon = issue.type === 'error' ? 'fa-times-circle' : issue.type === 'warning' ? 'fa-exclamation-circle' : 'fa-check-circle';
      issuesHtml += `
        <div class="col-md-6">
          <div class="alert alert-${typeClass} border-${typeClass} mb-0">
            <i class="fas ${icon}"></i> <strong>${issue.category}</strong><br>
            <small>${issue.msg}</small>
          </div>
        </div>
      `;
    });
    document.getElementById('issuesList').innerHTML = issuesHtml || '<p class="text-center text-muted">No issues found</p>';

    // Keywords
    const keywords = data.keywords || [];
    let kwHtml = '';
    if (keywords.length === 0) {
      kwHtml = '<tr><td colspan="4" class="text-center text-muted py-4">No keywords found</td></tr>';
    } else {
      keywords.forEach((kw, i) => {
        kwHtml += `
          <tr>
            <td><strong>${i + 1}</strong></td>
            <td class="fw-bold text-primary">${kw.keyword}</td>
            <td>${kw.frequency}</td>
            <td><small>${kw.density || 0}%</small></td>
          </tr>
        `;
      });
    }
    document.getElementById('kwTableBody').innerHTML = kwHtml;
  },

  updateLengthBar(prefix, text, max) {
    const len = (text || '').length;
    const pct = (len / max) * 100;
    document.getElementById(prefix + 'Text').textContent = len;
    const bar = document.getElementById(prefix + 'Bar');
    if (bar) {
      bar.style.width = Math.min(100, pct) + '%';
      if (len >= 30 && len <= max) {
        bar.className = 'progress-bar bg-success';
      } else if (len > 0) {
        bar.className = 'progress-bar bg-warning';
      }
    }
  },

  getGrade(score) {
    if (score >= 80) return 'A';
    if (score >= 60) return 'B';
    if (score >= 40) return 'C';
    return 'D';
  },

  getGradeClass(score) {
    if (score >= 80) return 'bg-success text-white';
    if (score >= 60) return 'bg-info text-white';
    if (score >= 40) return 'bg-warning text-dark';
    return 'bg-danger text-white';
  },

  showLoading() {
    document.getElementById('analyzeForm').parentElement.style.display = 'none';
    document.getElementById('loadingSection').style.display = 'block';
    document.getElementById('resultsSection').style.display = 'none';
    
    // Animate progress bar
    let progress = 0;
    const progressBar = document.getElementById('loadingProgress');
    const interval = setInterval(() => {
      progress += Math.random() * 30;
      if (progress > 90) progress = 90;
      progressBar.style.width = progress + '%';
      if (progress >= 90) clearInterval(interval);
    }, 200);
  },

  showResults() {
    document.getElementById('analyzeForm').parentElement.style.display = 'block';
    document.getElementById('loadingSection').style.display = 'none';
    document.getElementById('resultsSection').style.display = 'block';
    document.getElementById('loadingProgress').style.width = '100%';
  }
};

document.addEventListener('DOMContentLoaded', () => App.init());
</script>
