// ==========================================
// GALLERY PAGE JAVASCRIPT
// Premium Modern School Website Interactions
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    // ===== FADE-IN ANIMATIONS =====
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all gallery items for fade-in animation
    document.querySelectorAll('.gallery-item').forEach(item => {
        observer.observe(item);
    });

    // ===== GALLERY MODAL FUNCTIONALITY =====
    const modal = document.getElementById('galleryModal');
    const modalImg = document.getElementById('modalImage');
    const modalVideo = document.getElementById('modalVideo');
    const modalCaption = document.getElementById('modalCaption');
    const closeBtn = document.querySelector('.close-modal');

    // Open modal when gallery item is clicked
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();

            const media = this.querySelector('.gallery-media img, .gallery-media video');
            const overlayContent = this.querySelector('.overlay-content');

            if (media) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden'; // Prevent background scrolling

                // Handle image modal
                if (media.tagName === 'IMG') {
                    modalImg.style.display = 'block';
                    modalVideo.style.display = 'none';
                    modalImg.src = media.src;
                    modalImg.alt = media.alt;
                }
                // Handle video modal
                else if (media.tagName === 'VIDEO') {
                    modalImg.style.display = 'none';
                    modalVideo.style.display = 'block';
                    modalVideo.src = media.src;
                    modalVideo.load(); // Reload video for modal
                }

                // Set modal caption
                if (overlayContent) {
                    modalCaption.textContent = overlayContent.querySelector('h3').textContent;
                }
            }
        });
    });

    // Close modal functionality
    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore scrolling

        // Stop video when closing modal
        if (modalVideo) {
            modalVideo.pause();
            modalVideo.currentTime = 0;
        }
    }

    // Close modal when close button is clicked
    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    // Close modal when clicking outside the modal content
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            closeModal();
        }
    });

    // ===== SMOOTH SCROLLING =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ===== NAVIGATION ACTIVE STATE =====
    function updateActiveNavLink() {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');

        let current = '';

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            if (pageYOffset >= sectionTop - 100) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').includes(current)) {
                link.classList.add('active');
            }
        });
    }

    // Update active navigation on scroll
    window.addEventListener('scroll', updateActiveNavLink);
    updateActiveNavLink(); // Initial call

    // ===== MOBILE NAVIGATION TOGGLE =====
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    if (navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', function() {
            navbarCollapse.classList.toggle('show');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!navbarCollapse.contains(e.target) && !navbarToggler.contains(e.target)) {
                navbarCollapse.classList.remove('show');
            }
        });
    }

    // ===== LOADING ANIMATION =====
    window.addEventListener('load', function() {
        // Add loaded class to body for any loading animations
        document.body.classList.add('loaded');

        // Trigger initial animations
        setTimeout(() => {
            document.querySelectorAll('.gallery-item').forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100);
            });
        }, 300);
    });

    // ===== VIDEO AUTOPLAY HANDLING =====
    // Ensure videos autoplay on mobile (with muted attribute)
    document.querySelectorAll('video').forEach(video => {
        video.addEventListener('loadeddata', function() {
            // Videos are already set to autoplay and muted in HTML
            // This ensures they work across different browsers
            if (video.paused) {
                video.play().catch(e => {
                    // Autoplay failed, user interaction required
                    console.log('Autoplay prevented by browser');
                });
            }
        });
    });

    // ===== PERFORMANCE OPTIMIZATION =====
    // Lazy load images (if not already handled by browser)
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // ===== ERROR HANDLING =====
    window.addEventListener('error', function(e) {
        console.error('Gallery page error:', e.error);
        // Could implement user-friendly error messages here
    });

    // ===== ACCESSIBILITY ENHANCEMENTS =====
    // Add ARIA labels and keyboard navigation
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.setAttribute('tabindex', '0');
        item.setAttribute('role', 'button');
        item.setAttribute('aria-label', 'Open gallery item in modal');
    });

    // Keyboard navigation for gallery items
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            const focusedElement = document.activeElement;
            if (focusedElement.classList.contains('gallery-item')) {
                e.preventDefault();
                focusedElement.click();
            }
        }
    });
});