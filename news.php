<?php
$page_title = 'News & Announcements - Apex Academy';
$page_css = 'assets/css/news.css';
include __DIR__ . '/includes/header.php';
?>

<section class="news-hero">
  <div class="container">
    <h1 class="fade-in-up">News & Announcements</h1>
    <p class="fade-in-up" style="animation-delay: 0.2s;">Stay updated with the latest happenings at Apex Academy</p>
  </div>
</section>

<section class="school-updates">
  <div class="container">
    <h2 class="section-title fade-in-up">School Updates</h2>
    <div class="updates-grid">
      <div class="update-card fade-in-up" style="animation-delay: 0.1s;">
        <div class="card-image">
          <img src="<?php echo app_url('assets/media/stem-fair.svg'); ?>" alt="STEM Fair Innovation Showcase">
          <div class="card-date">March 15, 2026</div>
        </div>
        <div class="card-content">
          <h3>STEM Fair 2026: Innovation Showcase</h3>
          <p>Our annual STEM Fair featured over 200 student projects, from AI-powered recycling systems to sustainable energy solutions. Congratulations to all participants for their creativity and dedication.</p>
          <a href="#" class="read-more">Read More →</a>
        </div>
      </div>

      <div class="update-card fade-in-up" style="animation-delay: 0.2s;">
        <div class="card-image">
          <img src="<?php echo app_url('assets/media/sports-tournament.svg'); ?>" alt="Sports Championship">
          <div class="card-date">March 10, 2026</div>
        </div>
        <div class="card-content">
          <h3>Inter-House Sports Championship Results</h3>
          <p>The annual Inter-House Sports Championship concluded with Thunder House emerging as champions. The tournament showcased exceptional talent in basketball, soccer, and track events.</p>
          <a href="#" class="read-more">Read More →</a>
        </div>
      </div>

      <div class="update-card fade-in-up" style="animation-delay: 0.3s;">
        <div class="card-image">
          <img src="<?php echo app_url('assets/media/art-exhibition.svg'); ?>" alt="Art Exhibition">
          <div class="card-date">March 5, 2026</div>
        </div>
        <div class="card-content">
          <h3>Annual Art Exhibition Opens</h3>
          <p>The Annual Art Exhibition featuring student artwork from all grades is now open in the school gallery. The exhibition showcases diverse mediums including painting, sculpture, and digital art.</p>
          <a href="#" class="read-more">Read More →</a>
        </div>
      </div>

      <div class="update-card fade-in-up" style="animation-delay: 0.4s;">
        <div class="card-image">
          <img src="<?php echo app_url('assets/media/science-lab.svg'); ?>" alt="Robotics Lab">
          <div class="card-date">February 28, 2026</div>
        </div>
        <div class="card-content">
          <h3>New Robotics Lab Inauguration</h3>
          <p>Our state-of-the-art Robotics Lab has been officially inaugurated, equipped with the latest robotics kits and 3D printers. Students will begin hands-on robotics courses next week.</p>
          <a href="#" class="read-more">Read More →</a>
        </div>
      </div>

      <div class="update-card fade-in-up" style="animation-delay: 0.5s;">
        <div class="card-image">
          <img src="<?php echo app_url('assets/media/community-service.svg'); ?>" alt="Environmental Campaign">
          <div class="card-date">February 20, 2026</div>
        </div>
        <div class="card-content">
          <h3>Environmental Awareness Campaign Launch</h3>
          <p>Apex Academy launches its annual Environmental Awareness Campaign with tree planting drives and recycling initiatives. Over 500 students participated in the opening ceremony.</p>
          <a href="#" class="read-more">Read More →</a>
        </div>
      </div>

      <div class="update-card fade-in-up" style="animation-delay: 0.6s;">
        <div class="card-image">
          <img src="<?php echo app_url('assets/media/graduation.svg'); ?>" alt="Graduation Ceremony">
          <div class="card-date">February 15, 2026</div>
        </div>
        <div class="card-content">
          <h3>Class of 2026 Graduation Ceremony</h3>
          <p>The graduation ceremony for the Class of 2026 was held with great pomp and ceremony. 98% of graduates secured admissions to top universities worldwide.</p>
          <a href="#" class="read-more">Read More →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="upcoming-events">
  <div class="container">
    <h2 class="section-title fade-in-up">Upcoming Events</h2>
    <div class="timeline">
      <div class="timeline-item fade-in-up" style="animation-delay: 0.1s;">
        <div class="timeline-marker">
          <div class="timeline-date">April 15, 2026</div>
        </div>
        <div class="timeline-content">
          <h3>Parent-Teacher Conference</h3>
          <p>Annual Parent-Teacher Conference for all grades. Individual meetings with teachers to discuss student progress and development plans.</p>
          <div class="event-details">
            <span class="event-time">⏰ 9:00 AM - 5:00 PM</span>
            <span class="event-location">📍 School Auditorium</span>
          </div>
        </div>
      </div>
      <!-- additional events omitted for brevity -->
    </div>
  </div>
</section>

<?php
$extra_footer = <<<'HTML'
<script>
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

