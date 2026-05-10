<?php
$page_title = 'Apex Academy';
$page_css = 'assets/css/index.css';
$extra_head = '<style>html,body{height:100%;} /* reduce top padding for header compensation on this page */ body{padding-top:64px;} .site-content{display:flex;flex-direction:column;min-height:calc(100vh - 64px);} .hero{flex:1;min-height:0;display:flex;align-items:center;justify-content:center}</style>';
include __DIR__ . '/includes/header.php';
?>
<section class="hero" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?php echo app_url('assets/media/hero-bg.jpg'); ?>') no-repeat center center; background-size: cover; background-attachment: fixed;">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-12">
                <h1>Apex Academy</h1>
                <p class="tagline">Building Future Leaders Through Excellence</p>
                <p class="description">A premier institution dedicated to academic excellence, character development, and preparing students for success in an ever-changing world.</p>
                <div class="d-flex justify-content-center">
                    <a href="<?php echo app_url('admissions.php'); ?>" class="btn btn-primary">Explore More</a>
                    <a href="<?php echo app_url('contact.php'); ?>" class="btn btn-outline-light">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>