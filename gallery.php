<?php
$page_title = 'Gallery - Apex Academy';
include __DIR__ . '/includes/header.php';
?>

<style>
.gallery-hero {
    background: linear-gradient(135deg, #004080, #0066cc);
    color: white;
    padding: 80px 0 60px;
    text-align: center;
}
.gallery-hero h1 { font-size: 3rem; font-weight: 700; margin-bottom: 1rem; }
.gallery-hero .lead { font-size: 1.2rem; opacity: 0.9; max-width: 700px; margin: 0 auto; }
.hero-stats { display: flex; gap: 3rem; justify-content: center; margin-top: 2rem; }
.stat-number { font-size: 2.5rem; font-weight: 700; display: block; }
.stat-label { font-size: 0.9rem; opacity: 0.8; text-transform: uppercase; }

.gallery-section { padding: 60px 0; background: #f5f6fa; }
.gallery-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
    gap: 1.5rem; 
}
.gallery-item {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    aspect-ratio: 4/3;
    cursor: pointer;
}
.gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}
.gallery-item:hover img {
    transform: scale(1.1);
}
.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 30px 20px 20px;
    transform: translateY(100%);
    transition: transform 0.3s;
}
.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}
.gallery-overlay h3 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 5px;
}
.gallery-overlay p {
    font-size: 0.9rem;
    opacity: 0.9;
    margin: 0;
}
@media (max-width: 768px) {
    .gallery-hero h1 { font-size: 2rem; }
    .gallery-grid { grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); }
}
@media (max-width: 576px) {
    .gallery-grid { grid-template-columns: 1fr; }
    .hero-stats { flex-direction: column; gap: 1rem; }
}
</style>

<section class="gallery-hero">
  <div class="container">
    <h1>Our Gallery</h1>
    <p class="lead">Explore the vibrant community and dynamic learning environment at Apex Academy.</p>
    <div class="hero-stats">
      <div><span class="stat-number">1500+</span><span class="stat-label">Students</span></div>
      <div><span class="stat-number">120+</span><span class="stat-label">Faculty</span></div>
      <div><span class="stat-number">25+</span><span class="stat-label">Years</span></div>
    </div>
  </div>
</section>

<section class="gallery-section">
  <div class="container">
    <div class="gallery-grid">
      
      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/207684/pexels-photo-207684.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="School Campus"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=1';">
        <div class="gallery-overlay">
          <h3>School Campus</h3>
          <p>Modern facilities for academic excellence</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/256490/pexels-photo-256490.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Library"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=2';">
        <div class="gallery-overlay">
          <h3>Library</h3>
          <p>Extensive collection of books and resources</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/5151697/pexels-photo-5151697.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Classroom"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=3';">
        <div class="gallery-overlay">
          <h3>Modern Classroom</h3>
          <p>Interactive learning environment</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/2280571/pexels-photo-2280571.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Science Lab"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=4';">
        <div class="gallery-overlay">
          <h3>Science Laboratory</h3>
          <p>Hands-on experimentation and discovery</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/6146993/pexels-photo-6146993.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Computer Lab"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=5';">
        <div class="gallery-overlay">
          <h3>Computer Lab</h3>
          <p>Digital skills for the future</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/296301/pexels-photo-296301.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Sports Field"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=6';">
        <div class="gallery-overlay">
          <h3>Sports Field</h3>
          <p>Athletic excellence and teamwork</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/5212345/pexels-photo-5212345.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Art Class"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=7';">
        <div class="gallery-overlay">
          <h3>Art Studio</h3>
          <p>Creative expression and design</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/207692/pexels-photo-207692.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Auditorium"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=8';">
        <div class="gallery-overlay">
          <h3>Auditorium</h3>
          <p>Events and performances</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/1205651/pexels-photo-1205651.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="School Building"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=9';">
        <div class="gallery-overlay">
          <h3>Campus Grounds</h3>
          <p>Beautiful spaces for learning and growth</p>
        </div>
      </div>

      <div class="gallery-item">
        <img src="https://images.pexels.com/photos/5905557/pexels-photo-5905557.jpeg?auto=compress&cs=tinysrgb&w=600&h=400&fit=crop" 
             alt="Graduation"
             onerror="this.onerror=null; this.src='https://picsum.photos/600/400?random=10';">
        <div class="gallery-overlay">
          <h3>Graduation</h3>
          <p>Celebrating student success</p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>