<?php
// public/contact.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
$page_title = 'Contact Us';
$plain_layout = true;
$body_class = 'landing-page';
include __DIR__ . '/../includes/header.php';
?>

<section class="contact-hero">
    <div class="container">
        <h1>Get in Touch</h1>
        <p>We'd love to hear from you. Reach out with any questions.</p>
    </div>
</section>

<section class="contact-content">
    <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem;">
        
        <div class="contact-details">
            <h2>Contact Information</h2>
            
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h3>Head Office</h3>
                    <p>123 Ali Hassan Mwinyi Road<br>Dar es Salaam, Tanzania</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-phone"></i>
                <div>
                    <h3>Phone</h3>
                    <p>+255 622 628 675<br>Mon - Fri, 8am - 6pm</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h3>Email</h3>
                    <p><?php echo get_setting('contact_email', 'support@primeestates.co.tz'); ?></p>
                </div>
            </div>
        </div>

        <div class="contact-form-container">
            <h2>Send a Message</h2>
            <form action="submit_inquiry.php" method="POST" class="validate-form">
                <input type="hidden" name="redirect" value="contact.php">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
            </form>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success" style="margin-top: 1rem;">
                    <i class="fas fa-check-circle"></i> Thank you! Your message has been sent.
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
