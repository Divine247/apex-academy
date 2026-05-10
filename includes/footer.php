<?php
// Shared footer include — uses app_url(), supports $page_js and $extra_footer.
?>
  </div><!-- .site-content -->
  
  <!-- FOOTER -->
  <footer class="site-footer">
    <!-- Top Wave -->
    <div class="footer-wave">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100"><path fill="#0b2a3b" d="M0,64L80,58.7C160,53,320,43,480,48C640,53,800,75,960,74.7C1120,75,1280,53,1360,42.7L1440,32L1440,100L1360,100C1280,100,1120,100,960,100C800,100,640,100,480,100C320,100,160,100,80,100L0,100Z"/></svg>
    </div>
    
    <!-- Main Footer Content -->
    <div class="footer-main">
      <div class="container">
        <div class="row g-4">
          
          <!-- About -->
          <div class="col-lg-4 col-md-6">
            <div class="footer-brand">
              <div class="footer-logo">🎓</div>
              <h4>Apex Academy</h4>
            </div>
            <p class="footer-about">A premier educational institution committed to academic excellence, character development, and preparing students for success in a dynamic world.</p>
            <div class="footer-social">
              <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
              <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
              <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
              <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
          </div>
          
          <!-- Quick Links -->
          <div class="col-lg-2 col-md-6">
            <h5 class="footer-heading">Quick Links</h5>
            <ul class="footer-links">
              <li><a href="<?php echo app_url('index.php'); ?>"><i class="fa fa-chevron-right"></i> Home</a></li>
              <li><a href="<?php echo app_url('about.php'); ?>"><i class="fa fa-chevron-right"></i> About Us</a></li>
              <li><a href="<?php echo app_url('admissions.php'); ?>"><i class="fa fa-chevron-right"></i> Admissions</a></li>
              <li><a href="<?php echo app_url('academics.php'); ?>"><i class="fa fa-chevron-right"></i> Academics</a></li>
              <li><a href="<?php echo app_url('gallery.php'); ?>"><i class="fa fa-chevron-right"></i> Gallery</a></li>
            </ul>
          </div>
          
          <!-- Programs -->
          <div class="col-lg-3 col-md-6">
            <h5 class="footer-heading">Our Programs</h5>
            <ul class="footer-links">
              <li><a href="#"><i class="fa fa-chevron-right"></i> Junior Secondary</a></li>
              <li><a href="#"><i class="fa fa-chevron-right"></i> Senior Secondary - Science</a></li>
              <li><a href="#"><i class="fa fa-chevron-right"></i> Senior Secondary - Arts</a></li>
              <li><a href="#"><i class="fa fa-chevron-right"></i> Senior Secondary - Commercial</a></li>
              <li><a href="#"><i class="fa fa-chevron-right"></i> Vocational & Technical</a></li>
            </ul>
          </div>
          
          <!-- Contact -->
          <div class="col-lg-3 col-md-6">
            <h5 class="footer-heading">Contact Us</h5>
            <ul class="footer-contact">
              <li>
                <span class="contact-icon"><i class="fa fa-map-marker-alt"></i></span>
                <span>123 Apex Street, Knowledge City, Nigeria</span>
              </li>
              <li>
                <span class="contact-icon"><i class="fa fa-phone"></i></span>
                <a href="tel:+2347062497711">+234 706 249 7711</a>
              </li>
              <li>
                <span class="contact-icon"><i class="fa fa-envelope"></i></span>
                <a href="mailto:info@apexacademy.edu">info@apexacademy.edu</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Bottom Bar -->
    <div class="footer-bottom">
      <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
          <p class="mb-0">&copy; <?php echo date('Y'); ?> Apex Academy. All rights reserved.</p>
          <div class="footer-bottom-links">
            <a href="#">Privacy Policy</a>
            <span class="divider">|</span>
            <a href="#">Terms of Service</a>
            <span class="divider">|</span>
            <a href="<?php echo app_url('contact.php'); ?>">Contact</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <?php if (!empty($page_js)): ?>
    <script src="<?php echo app_url($page_js); ?>"></script>
  <?php endif; ?>
  <?php if (!empty($extra_footer)) echo $extra_footer; ?>
  
  <style>
  /* ===== FOOTER STYLES ===== */
  .site-footer {
    margin-top: auto;
    color: #ffffff;
    font-family: 'Segoe UI', sans-serif;
  }
  
  /* Wave */
  .footer-wave {
    line-height: 0;
    margin-bottom: -2px;
  }
  .footer-wave svg {
    width: 100%;
    height: auto;
  }
  
  /* Main Footer */
  .footer-main {
    background: linear-gradient(135deg, #0b2a3b 0%, #0d3b4e 50%, #0f4c62 100%);
    padding: 50px 0 30px;
  }
  
  .footer-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
  }
  .footer-logo {
    width: 48px;
    height: 48px;
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    border: 2px solid rgba(255,255,255,0.2);
  }
  .footer-brand h4 {
    margin: 0;
    font-weight: 700;
    font-size: 1.3rem;
    color: #ffc107;
  }
  
  .footer-about {
    color: rgba(255,255,255,0.75);
    font-size: 0.9rem;
    line-height: 1.7;
    margin-bottom: 20px;
  }
  
  /* Social Icons */
  .footer-social {
    display: flex;
    gap: 10px;
  }
  .footer-social a {
    width: 38px;
    height: 38px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.9rem;
  }
  .footer-social a:hover {
    background: #ffc107;
    color: #0b2a3b;
    transform: translateY(-3px);
  }
  
  /* Headings */
  .footer-heading {
    color: #ffc107;
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 18px;
    padding-bottom: 10px;
    position: relative;
  }
  .footer-heading::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background: #ffc107;
    border-radius: 2px;
  }
  
  /* Links */
  .footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .footer-links li {
    margin-bottom: 10px;
  }
  .footer-links a {
    color: rgba(255,255,255,0.75);
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: inline-block;
  }
  .footer-links a i {
    font-size: 0.65rem;
    margin-right: 8px;
    opacity: 0;
    transition: all 0.3s;
    color: #ffc107;
  }
  .footer-links a:hover {
    color: #ffc107;
    transform: translateX(5px);
  }
  .footer-links a:hover i {
    opacity: 1;
  }
  
  /* Contact */
  .footer-contact {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .footer-contact li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 15px;
    color: rgba(255,255,255,0.75);
    font-size: 0.9rem;
  }
  .contact-icon {
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,0.08);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #ffc107;
    font-size: 0.85rem;
  }
  .footer-contact a {
    color: rgba(255,255,255,0.75);
    text-decoration: none;
    transition: color 0.3s;
  }
  .footer-contact a:hover {
    color: #ffc107;
  }
  
  /* Bottom Bar */
  .footer-bottom {
    background: #071d29;
    padding: 18px 0;
    margin: 0;
    font-size: 0.85rem;
    color: rgba(255,255,255,0.6);
  }
  .footer-bottom-links a {
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    transition: color 0.3s;
  }
  .footer-bottom-links a:hover {
    color: #ffc107;
  }
  .divider {
    color: rgba(255,255,255,0.3);
    margin: 0 10px;
  }
  
  /* Responsive */
  @media (max-width: 768px) {
    .footer-main { padding: 40px 0 20px; }
    .footer-bottom .d-flex { flex-direction: column; gap: 10px; text-align: center; }
  }

  /* Remove whitespace below last section */
.site-content section:last-of-type {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
}
.site-content > *:last-child {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
}
  
  </style>
</body>
</html>