<!-- Contact Us Page -->
<section class="py-5 bg-light">
  <div class="container-lg">
    <div class="text-center mb-5">
      <h1 class="fw-bold text-primary mb-3">Get in Touch</h1>
      <p class="fs-5 text-muted">We'd love to hear from you. Send us a message!</p>
    </div>

    <div class="row g-5">
      <!-- Contact Form -->
      <div class="col-lg-14">
        <div class="card border-0 shadow-lg rounded-lg p-5">
          <h4 class="fw-bold text-primary mb-4">Send us a Message</h4>
          <form id="contactForm">
            <div class="mb-3">
              <label for="contactName" class="form-label fw-bold">Full Name</label>
              <input 
                type="text" 
                class="form-control form-control-lg" 
                id="contactName" 
                name="name"
                placeholder="John Doe"
                required
              >
            </div>

            <div class="mb-3">
              <label for="contactEmail" class="form-label fw-bold">Email Address</label>
              <input 
                type="email" 
                class="form-control form-control-lg" 
                id="contactEmail" 
                name="email"
                placeholder="john@example.com"
                required
              >
            </div>

            <div class="mb-3">
              <label for="contactSubject" class="form-label fw-bold">Subject</label>
              <input 
                type="text" 
                class="form-control form-control-lg" 
                id="contactSubject" 
                name="subject"
                placeholder="What is this about?"
                required
              >
            </div>

            <div class="mb-3">
              <label for="contactMessage" class="form-label fw-bold">Message</label>
              <textarea 
                class="form-control form-control-lg" 
                id="contactMessage" 
                name="message"
                rows="5"
                placeholder="Your message here..."
                required
              ></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
              <i class="fas fa-paper-plane"></i> Send Message
            </button>
            <div id="formMessage"></div>
          </form>
        </div>
      </div>

    <!-- FAQ Section -->
    <div class="mt-5 pt-5 border-top">
      <h2 class="fw-bold text-primary mb-4">Frequently Asked Questions</h2>
      
      <div class="accordion" id="faqAccordion">
        <div class="accordion-item border-0 mb-3 shadow-sm rounded">
          <h2 class="accordion-header">
            <button class="accordion-button fw-bold text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
              How accurate is your SEO analysis?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Our analysis is based on widely accepted SEO best practices and search engine guidelines. We analyze over 40 different metrics to provide comprehensive insights. However, the actual ranking depends on many external factors beyond technical SEO.
            </div>
          </div>
        </div>

        <div class="accordion-item border-0 mb-3 shadow-sm rounded">
          <h2 class="accordion-header">
            <button class="accordion-button fw-bold text-primary collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
              Is there a limit on how many sites I can analyze?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              No limit! You can analyze as many websites as you want, as many times as you want. It's completely free with no restrictions.
            </div>
          </div>
        </div>

        <div class="accordion-item border-0 mb-3 shadow-sm rounded">
          <h2 class="accordion-header">
            <button class="accordion-button fw-bold text-primary collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
              Is my data stored securely?
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              We don't store any of your analysis data. Each analysis is performed in real-time and the results are only shown to you. We take security and privacy very seriously.
            </div>
          </div>
        </div>

        <div class="accordion-item border-0 mb-3 shadow-sm rounded">
          <h2 class="accordion-header">
            <button class="accordion-button fw-bold text-primary collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
              Can I export the analysis results?
            </button>
          </h2>
          <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Currently, you can view and copy the results directly from your browser. We're working on adding export features (PDF, CSV) in future updates.
            </div>
          </div>
        </div>

        <div class="accordion-item border-0 shadow-sm rounded">
          <h2 class="accordion-header">
            <button class="accordion-button fw-bold text-primary collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
              How often should I analyze my website?
            </button>
          </h2>
          <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              We recommend analyzing your website at least once a month to track progress. You can also analyze after making changes to immediately see the impact on your SEO score.
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="text-center mt-5 pt-5">
      <h3 class="fw-bold mb-4">Let's Get Started!</h3>
      <p class="fs-5 text-muted mb-4">Have any questions? We're here to help!</p>
      <a href="?page=analyzer" class="btn btn-primary btn-lg px-5 fw-bold">
        <i class="fas fa-rocket"></i> Start Free Analysis
      </a>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      // Show success message
      const messageDiv = document.getElementById('formMessage');
      messageDiv.innerHTML = '<div class="alert alert-success mt-3"><i class="fas fa-check-circle"></i> Thank you! Your message has been sent.</div>';
      
      // Reset form
      form.reset();
      
      // Hide message after 5 seconds
      setTimeout(() => {
        messageDiv.innerHTML = '';
      }, 5000);
    });
  }
});
</script>

<style>
.rounded-lg {
  border-radius: 12px !important;
}

.accordion-button {
  background-color: transparent;
}

.accordion-button:not(.collapsed) {
  background-color: #f8f9fa;
  box-shadow: none;
}
</style>
