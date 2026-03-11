<!-- Home Page -->
<section class="hero-section py-5 bg-primary text-white">
  <div class="container-lg">
    <div class="row align-items-center min-vh-75">
      <div class="col-lg-6 mb-5 mb-lg-0">
        <h1 class="display-3 fw-bold mb-4">Boost Your SEO Ranking</h1>
        <p class="lead mb-4 fs-5">
          Analyze your website's SEO performance instantly. Get actionable insights to improve search engine rankings and attract more organic traffic.
        </p>
        <div class="d-flex gap-3">
          <a href="?page=analyzer" class="btn btn-light btn-lg px-5 fw-bold">
            <i class="fas fa-rocket"></i> Start Analyzing
          </a>
          <a href="?page=about" class="btn btn-outline-light btn-lg px-5">
            Learn More
          </a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card bg-white text-dark shadow-lg p-4" style="border-radius: 15px;">
          <div class="text-center">
            <i class="fas fa-globe fa-5x text-primary mb-3"></i>
            <h3>Free SEO Analysis</h3>
            <p class="text-muted">Analyze any website and get instant SEO insights</p>
            <hr>
            <div class="row g-3">
              <div class="col-6">
                <div class="p-3 bg-light rounded">
                  <h4 class="text-primary mb-0" id="homeStatAnalyses">—</h4>
                  <small class="text-muted">Total Analyses</small>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3 bg-light rounded">
                  <h4 class="text-primary mb-0" id="homeStatScore">—</h4>
                  <small class="text-muted">Avg Score</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
  <div class="container-lg">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary mb-2">Why Choose Our SEO Analyzer?</h2>
      <p class="text-muted fs-5">Everything you need to optimize your website</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-lg overflow-hidden">
          <div class="bg-primary text-white p-4 text-center">
            <i class="fas fa-tachometer-alt fa-3x"></i>
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold text-primary">Fast Analysis</h5>
            <p class="card-text text-muted">Get comprehensive SEO insights in seconds</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-lg overflow-hidden">
          <div class="bg-primary text-white p-4 text-center">
            <i class="fas fa-chart-line fa-3x"></i>
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold text-primary">Detailed Reports</h5>
            <p class="card-text text-muted">Complete breakdown of your site's SEO performance</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-lg overflow-hidden">
          <div class="bg-primary text-white p-4 text-center">
            <i class="fas fa-lock fa-3x"></i>
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold text-primary">100% Free</h5>
            <p class="card-text text-muted">No credit card required, analyze as much as you want</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
  <div class="container-lg text-center">
    <h2 class="fw-bold mb-4">Ready to Improve Your SEO?</h2>
    <p class="fs-5 mb-4">Start analyzing your website right now and get actionable insights</p>
    <a href="?page=analyzer" class="btn btn-light btn-lg px-5 fw-bold">
      <i class="fas fa-arrow-right"></i> Go to Analyzer
    </a>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', async () => {
  try {
    const res = await fetch('history.php?action=stats');
    const json = await res.json();
    if (json.success && json.data) {
      document.getElementById('homeStatAnalyses').textContent = json.data.total_analyses;
      document.getElementById('homeStatScore').textContent = json.data.avg_score.toFixed(1);
    }
  } catch (err) {
    console.error('Error loading stats:', err);
  }
});
</script>

<style>
.min-vh-75 {
  min-height: 75vh;
  display: flex;
  align-items: center;
}

.hero-section {
  background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
}

.rounded-lg {
  border-radius: 12px !important;
}
</style>
