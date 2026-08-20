<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/config/config.php';
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We're here to help. Reach out anytime!</p>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fab fa-whatsapp"></i>
                    <h5>WhatsApp</h5>
                    <p>Chat with us directly on WhatsApp for quick support</p>
                    <a href="<?= getWhatsAppLink() ?>" class="btn btn-whatsapp-sm" target="_blank">Open WhatsApp</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fas fa-envelope"></i>
                    <h5>Email</h5>
                    <p>Send us an email and we'll respond within 24 hours</p>
                    <p style="color:var(--accent);font-weight:500;"><?= getSetting('contact_email') ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-card">
                    <i class="fas fa-phone"></i>
                    <h5>Phone</h5>
                    <p>Call us during business hours for immediate assistance</p>
                    <p style="color:var(--accent);font-weight:500;"><?= getSetting('contact_phone') ?></p>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="dashboard-card">
                    <h4 class="mb-3">Send a Message</h4>
                    <form id="contactForm">
                        <div class="mb-3">
                            <label class="form-label-custom">Your Name</label>
                            <input type="text" class="form-control form-control-dark" placeholder="Full name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Email Address</label>
                            <input type="email" class="form-control form-control-dark" placeholder="you@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Subject</label>
                            <input type="text" class="form-control form-control-dark" placeholder="How can we help?" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Message</label>
                            <textarea class="form-control form-control-dark" rows="5" placeholder="Your message..." required></textarea>
                        </div>
                        <a href="<?= getWhatsAppLink() ?>" class="btn btn-primary-custom w-100" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Send via WhatsApp
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
