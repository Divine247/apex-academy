<?php
$page_title = 'Contact Us - Apex Academy';
$page_css = 'assets/css/contact.css';
include __DIR__ . '/includes/header.php';
?>

<section class="contact-hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <p class="eyebrow">Get in Touch</p>
        <h1>Contact Apex Academy</h1>
        <p class="lead">Reach our admissions team, academic support, or administrative office. We are here to help every family with school admissions, campus tours, and student services.</p>
      </div>
      <div class="col-lg-5 text-lg-end">
        <div class="hero-badge">Open Monday to Friday • 8:00 AM – 5:00 PM</div>
      </div>
    </div>
  </div>
</section>

<section class="contact-section">
  <div class="container">
    <div class="row gx-5 align-items-start">
      <div class="col-xl-5">
        <div class="contact-card mb-4">
          <div class="card-icon">📍</div>
          <div>
            <h3>School Address</h3>
            <p>123 Apex Street<br>Knowledge City, Lagos, Nigeria</p>
          </div>
        </div>
        <div class="contact-card mb-4">
          <div class="card-icon">📞</div>
          <div>
            <h3>Phone</h3>
            <p>Admissions: <a href="tel:+2347062497711">+234 706 249 7711</a><br>Office: <a href="tel:+2349037298972">+234 903 729 8972</a></p>
          </div>
        </div>
        <div class="contact-card mb-4">
          <div class="card-icon">✉️</div>
          <div>
            <h3>Email</h3>
            <p>General: <a href="mailto:info@apexacademy.edu">info@apexacademy.edu</a><br>Admissions: <a href="mailto:admissions@apexacademy.edu">admissions@apexacademy.edu</a></p>
          </div>
        </div>
        <div class="contact-card mb-4">
          <div class="card-icon">🕒</div>
          <div>
            <h3>Office Hours</h3>
            <p>Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 9:00 AM - 12:00 PM<br>Sunday: Closed</p>
          </div>
        </div>
      </div>
      <div class="col-xl-7">
        <div class="form-card p-4 p-md-5 shadow-sm rounded-4">
          <h2>Send Us a Message</h2>
          <p class="text-muted mb-4">Share your questions and our team will get back to you within 24 hours.</p>
          <form id="contactForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="fullName" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fullName" name="fullName" required>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
              <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control" id="phone" name="phone" required>
              </div>
              <div class="col-md-6">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" class="form-control" id="subject" name="subject" required>
              </div>
              <div class="col-12">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary btn-lg">Submit Inquiry</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #004080 0%, #0066cc 100%); color: white;">
        <h5 class="modal-title" id="successModalLabel">📧 Message Sent Successfully!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
        <h4>Thank You!</h4>
        <p>Your message has been sent successfully. We will get back to you within 24 hours.</p>
        <p class="mb-0"><strong>Message Reference:</strong> <span id="messageRef"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php
$extra_footer = <<<'HTML'
<script>
// Form submission handler
document.getElementById('contactForm').addEventListener('submit', async function(e) {
  e.preventDefault(); // Prevent default form submission

  const submitBtn = this.querySelector('button[type="submit"]');
  const originalText = submitBtn.textContent;

  // Show loading state
  submitBtn.textContent = 'Sending...';
  submitBtn.disabled = true;

  try {
    // Prepare form data
    const formData = new FormData(this);

    // Send to Formspree (replace YOUR_FORM_ID with your actual form ID)
    const response = await fetch('https://formspree.io/f/mykblolr', {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json'
      }
    });

    if (response.ok) {
      // Generate message reference
      const timestamp = Date.now();
      const randomNum = Math.floor(Math.random() * 1000);
      const messageRef = `MSG-${timestamp}-${randomNum}`;

      // Show success modal
      document.getElementById('messageRef').textContent = messageRef;
      const successModal = new bootstrap.Modal(document.getElementById('successModal'));
      successModal.show();

      // Reset form
      this.reset();
    } else {
      throw new Error('Form submission failed');
    }

  } catch (error) {
    console.error('Error:', error);
    alert('There was an error sending your message. Please try again or contact us directly.');
  } finally {
    // Reset button state
    submitBtn.textContent = originalText;
    submitBtn.disabled = false;
  }
});

// Fade-in animation on scroll
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.animationPlayState = 'running';
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);

document.querySelectorAll('.fade-in-up').forEach(el => {
  observer.observe(el);
});
</script>
HTML;

include __DIR__ . '/includes/footer.php';

