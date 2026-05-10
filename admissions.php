<?php
$page_title = 'Admissions - Apex Academy';
$page_css = 'assets/css/admissions.css';
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="admissions-hero">
  <div class="container">
    <h1 class="fade-in-up">Join Apex Academy</h1>
    <p class="fade-in-up" style="animation-delay: 0.2s;">Your Gateway to Academic Excellence and Personal Growth</p>
  </div>
</section>

<!-- Admission Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <h2 class="section-title fade-in-up">Admission Requirements</h2>
    <div class="requirements-grid">
      <div class="requirement-card fade-in-up" style="animation-delay: 0.1s;">
        <div class="card-icon">📄</div>
        <h4>Application Form</h4>
        <p>Complete online application form with personal details, family information, and academic history.</p>
      </div>
      <div class="requirement-card fade-in-up" style="animation-delay: 0.2s;">
        <div class="card-icon">📊</div>
        <h4>Academic Records</h4>
        <p>Submit transcripts from previous schools, including grades from the last three academic years.</p>
      </div>
      <div class="requirement-card fade-in-up" style="animation-delay: 0.3s;">
        <div class="card-icon">🧠</div>
        <h4>Entrance Examination</h4>
        <p>Pass our comprehensive entrance exam covering Mathematics, English, Science, and General Knowledge.</p>
      </div>
      <div class="requirement-card fade-in-up" style="animation-delay: 0.4s;">
        <div class="card-icon">💬</div>
        <h4>Personal Interview</h4>
        <p>Attend an interview with our admissions committee to assess character, motivation, and fit for our community.</p>
      </div>
      <div class="requirement-card fade-in-up" style="animation-delay: 0.5s;">
        <div class="card-icon">🏥</div>
        <h4>Medical Certificate</h4>
        <p>Provide a medical certificate confirming good health and any special medical needs or allergies.</p>
      </div>
      <div class="requirement-card fade-in-up" style="animation-delay: 0.6s;">
        <div class="card-icon">💰</div>
        <h4>Fee Payment</h4>
        <p>Submit proof of payment for application fee and initial tuition deposit upon acceptance.</p>
      </div>
    </div>
  </div>
</section>

<!-- Application Process Section -->
<section class="process-section">
  <div class="container">
    <h2 class="section-title fade-in-up">Application Process</h2>
    <div class="process-timeline">
      <div class="timeline-item fade-in-up" style="animation-delay: 0.1s;">
        <div class="timeline-content">
          <div class="step-number">1</div>
          <h4>Submit Application</h4>
          <p>Complete and submit the online application form with all required documents.</p>
        </div>
      </div>
      <div class="timeline-item fade-in-up" style="animation-delay: 0.2s;">
        <div class="timeline-content">
          <div class="step-number">2</div>
          <h4>Entrance Exam</h4>
          <p>Take the scheduled entrance examination at our campus or designated center.</p>
        </div>
      </div>
      <div class="timeline-item fade-in-up" style="animation-delay: 0.3s;">
        <div class="timeline-content">
          <div class="step-number">3</div>
          <h4>Interview</h4>
          <p>Attend a personal interview with our admissions team and faculty members.</p>
        </div>
      </div>
      <div class="timeline-item fade-in-up" style="animation-delay: 0.4s;">
        <div class="timeline-content">
          <div class="step-number">4</div>
          <h4>Decision</h4>
          <p>Receive admission decision within 2-3 weeks of completing all requirements.</p>
        </div>
      </div>
      <div class="timeline-item fade-in-up" style="animation-delay: 0.5s;">
        <div class="timeline-content">
          <div class="step-number">5</div>
          <h4>Enrollment</h4>
          <p>Complete enrollment formalities, pay fees, and begin your journey at Apex Academy.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Fees and Tuition Section -->
<section class="fees-section">
  <div class="container">
    <h2 class="section-title fade-in-up">Fees & Tuition</h2>
    <div class="fees-table">
      <div class="fee-card featured fade-in-up" style="animation-delay: 0.1s;">
        <div class="fee-header">
          <h4>Annual Tuition</h4>
          <div class="fee-price">₦3,500,000<span>/year</span></div>
        </div>
        <ul class="fee-features">
          <li>✓ All academic subjects</li>
          <li>✓ Laboratory access</li>
          <li>✓ Library resources</li>
          <li>✓ Sports facilities</li>
          <li>✓ Extracurricular activities</li>
          <li>✓ Student counseling</li>
        </ul>
      </div>
      <div class="fee-card fade-in-up" style="animation-delay: 0.2s;">
        <div class="fee-header">
          <h4>Application Fee</h4>
          <div class="fee-price">₦50,000<span>one-time</span></div>
        </div>
        <ul class="fee-features">
          <li>✓ Processing fee</li>
          <li>✓ Entrance exam</li>
          <li>✓ Interview session</li>
        </ul>
      </div>
      <div class="fee-card fade-in-up" style="animation-delay: 0.3s;">
        <div class="fee-header">
          <h4>Additional Costs</h4>
          <div class="fee-price">₦250,000<span>/year</span></div>
        </div>
        <ul class="fee-features">
          <li>✓ Uniforms & books</li>
          <li>✓ Transportation</li>
          <li>✓ Field trips</li>
          <li>✓ Optional activities</li>
        </ul>
      </div>
    </div>
    <div class="fee-note fade-in-up" style="animation-delay: 0.4s;">
      <p><strong>Note:</strong> Tuition fees are subject to annual review. Financial aid and scholarships are available for eligible students. Contact our admissions office for detailed payment plans and scholarship information.</p>
    </div>
  </div>
</section>

<!-- Online Application Form Section -->
<section class="form-section">
  <div class="container">
    <h2 class="section-title fade-in-up">Online Application Form</h2>
    <div class="form-container fade-in-up" style="animation-delay: 0.2s;">
      <form id="applicationForm" action="#" method="POST" class="application-form">
        <div class="form-row">
          <div class="form-group">
            <label for="firstName">First Name *</label>
            <input type="text" id="firstName" name="firstName" required>
          </div>
          <div class="form-group">
            <label for="lastName">Last Name *</label>
            <input type="text" id="lastName" name="lastName" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" required>
          </div>
          <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="tel" id="phone" name="phone" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="dateOfBirth">Date of Birth *</label>
            <input type="date" id="dateOfBirth" name="dateOfBirth" required>
          </div>
          <div class="form-group">
            <label for="gradeApplying">Grade Applying For *</label>
            <select id="gradeApplying" name="gradeApplying" required>
              <option value="">Select Grade</option>
              <option value="grade9">Grade 9</option>
              <option value="grade10">Grade 10</option>
              <option value="grade11">Grade 11</option>
              <option value="grade12">Grade 12</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label for="currentSchool">Current School</label>
          <input type="text" id="currentSchool" name="currentSchool">
        </div>
        <div class="form-group">
          <label for="parentName">Parent/Guardian Name *</label>
          <input type="text" id="parentName" name="parentName" required>
        </div>
        <div class="form-group">
          <label for="parentEmail">Parent/Guardian Email *</label>
          <input type="email" id="parentEmail" name="parentEmail" required>
        </div>
        <div class="form-group">
          <label for="address">Home Address *</label>
          <textarea id="address" name="address" rows="3" required></textarea>
        </div>
        <div class="form-group">
          <label for="whyApex">Why do you want to join Apex Academy? *</label>
          <textarea id="whyApex" name="whyApex" rows="4" required></textarea>
        </div>
        <div class="form-group checkbox-group">
          <label class="checkbox-label">
            <input type="checkbox" name="terms" required>
            I agree to the terms and conditions and privacy policy *
          </label>
        </div>
        <button type="submit" class="submit-btn">Submit Application</button>
      </form>
    </div>
  </div>
</section>
  <div class="dates-timeline">
    <div class="date-item fade-in-up" style="animation-delay: 0.1s;">
      <div class="date-content">
        <div class="date-month">January</div>
        <div class="date-day">15</div>
    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header" style="background: linear-gradient(135deg, #004080 0%, #0066cc 100%); color: white;">
            <h5 class="modal-title" id="successModalLabel">🎉 Application Submitted</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <div style="font-size: 3.5rem; margin-bottom: 1rem;">✅</div>
            <h4>Thank You!</h4>
            <p>Your application has been submitted successfully. Our admissions team will review it and contact you.</p>
            <p class="mb-0"><strong>Application Reference:</strong> <span id="applicationRef"></span></p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    </div>
    <div class="date-item fade-in-up" style="animation-delay: 0.2s;">
      <div class="date-content">
        <div class="date-month">March</div>
        <div class="date-day">31</div>
        <h4>Early Admission Deadline</h4>
        <p>Deadline for early admission applications and scholarship consideration.</p>
      </div>
    </div>
    <div class="date-item fade-in-up" style="animation-delay: 0.3s;">
      <div class="date-content">
        <div class="date-month">April</div>
        <div class="date-day">15-30</div>
        <h4>Entrance Exams</h4>
        <p>Scheduled entrance examinations for all grade levels.</p>
      </div>
    </div>
    <div class="date-item fade-in-up" style="animation-delay: 0.4s;">
      <div class="date-content">
        <div class="date-month">May</div>
        <div class="date-day">15</div>
        <h4>Regular Admission Deadline</h4>
        <p>Final deadline for regular admission applications.</p>
      </div>
    </div>
    <div class="date-item fade-in-up" style="animation-delay: 0.5s;">
      <div class="date-content">
        <div class="date-month">June</div>
        <div class="date-day">1-15</div>
        <h4>Interviews</h4>
        <p>Personal interviews conducted for shortlisted candidates.</p>
      </div>
    </div>
    <div class="date-item fade-in-up" style="animation-delay: 0.6s;">
      <div class="date-content">
        <div class="date-month">July</div>
        <div class="date-day">15</div>
        <h4>Admission Results</h4>
        <p>Admission decisions released to all applicants.</p>
      </div>
    </div>
    <div class="date-item fade-in-up" style="animation-delay: 0.7s;">
      <div class="date-content">
        <div class="date-month">August</div>
        <div class="date-day">20</div>
        <h4>Orientation Day</h4>
        <p>Welcome orientation for new students and families.</p>
      </div>
    </div>
    <div class="date-item fade-in-up" style="animation-delay: 0.8s;">
      <div class="date-content">
        <div class="date-month">September</div>
        <div class="date-day">9</div>
        <h4>First Day of School</h4>
        <p>Official start of the new academic year.</p>
      </div>
    </div>
  </div>

<?php
$local_save_url = app_url('scripts/save_application.php');
$extra_footer = <<<HTML
<script>
console.log('Admissions extra footer loaded');

const __appForm = document.getElementById('applicationForm');
if (!__appForm) {
  console.error('applicationForm element not found');
} else {
  __appForm.addEventListener('submit', async function(e) {
    console.log('applicationForm submit start');
    e.preventDefault();

    const submitBtn = this.querySelector('.submit-btn');
    const originalText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) { submitBtn.textContent = 'Submitting...'; submitBtn.disabled = true; }

    let modalShown = false;
    const successEl = document.getElementById('successModal');
    const ensureCleanup = () => {
      document.body.classList.remove('modal-open');
      document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
    };

    try {
      const formData = new FormData(this);

      // Try Formspree first
      console.log('Attempting Formspree');
      try {
        const response = await fetch('https://formspree.io/f/mojppobz', { method: 'POST', body: formData, headers: { 'Accept': 'application/json' } });
        console.log('Formspree status', response.status);
        if (response.ok) {
          const applicationRef = 'APP-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
          document.getElementById('applicationRef').textContent = applicationRef;
          const successModal = bootstrap.Modal.getOrCreateInstance(successEl);
          setTimeout(() => { successModal.show(); modalShown = true; }, 50);
          successEl.addEventListener('hidden.bs.modal', ensureCleanup, { once: true });
          this.reset();
          return;
        } else {
          console.warn('Formspree non-OK', response.status);
        }
      } catch (err) {
        console.warn('Formspree fetch failed', err);
      }

      // Fallback to local save endpoint
      console.log('Trying local fallback', '{$local_save_url}');
      try {
        const fallbackResp = await fetch("{$local_save_url}", { method: 'POST', body: formData });
        console.log('Local status', fallbackResp.status);
        if (fallbackResp.ok) {
          const json = await fallbackResp.json();
          const applicationRef = json.ref || ('APP-' + Date.now() + '-' + Math.floor(Math.random() * 1000));
          document.getElementById('applicationRef').textContent = applicationRef;
          const successModal = bootstrap.Modal.getOrCreateInstance(successEl);
          setTimeout(() => { successModal.show(); modalShown = true; }, 50);
          successEl.addEventListener('hidden.bs.modal', ensureCleanup, { once: true });
          this.reset();
          return;
        } else {
          console.error('Local save non-OK', fallbackResp.status);
          throw new Error('Local save failed');
        }
      } catch (err) {
        console.error('Local fallback failed', err);
        throw err;
      }

    } catch (error) {
      console.error('Submission error', error);
      alert('There was an error submitting your application. Please try again or contact us directly.');
    } finally {
      if (!modalShown) ensureCleanup();
      if (submitBtn) { submitBtn.textContent = originalText; submitBtn.disabled = false; }
    }
  });
}

// Fade-in animation on scroll
const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -100px 0px' };
const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) { entry.target.style.animationPlayState = 'running'; observer.unobserve(entry.target); }
  });
}, observerOptions);
document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));
</script>
HTML;

include __DIR__ . '/includes/footer.php';

