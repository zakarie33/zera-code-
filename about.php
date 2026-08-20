<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/config/config.php';
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>About Zeracode</h1>
        <p>Code That Builds Businesses</p>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="dashboard-card mb-4">
                    <h3 class="mb-3">Our Mission</h3>
                    <p style="color:var(--text-secondary);line-height:1.8;">
                        Zeracode is a premium digital marketplace dedicated to helping developers, entrepreneurs, and businesses build faster with production-ready source code. We curate and deliver high-quality software systems, templates, and tools that save you months of development time.
                    </p>
                    <p style="color:var(--text-secondary);line-height:1.8;">
                        Whether you need a complete ERP system, a POS application, a school management system, or a modern admin dashboard, Zeracode has you covered with professionally built, tested, and documented projects.
                    </p>
                </div>
                
                <div class="dashboard-card mb-4">
                    <h3 class="mb-3">What We Offer</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:40px;height:40px;border-radius:8px;background:rgba(34,197,94,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-check" style="color:var(--accent);"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Production-Ready Systems</h6>
                                    <small style="color:var(--text-secondary);">Complete, tested, and ready to deploy</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:40px;height:40px;border-radius:8px;background:rgba(34,197,94,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-check" style="color:var(--accent);"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Full Documentation</h6>
                                    <small style="color:var(--text-secondary);">Installation guides and documentation included</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:40px;height:40px;border-radius:8px;background:rgba(34,197,94,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-check" style="color:var(--accent);"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">WhatsApp Support</h6>
                                    <small style="color:var(--text-secondary);">24/7 support for all purchases</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:40px;height:40px;border-radius:8px;background:rgba(34,197,94,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="fas fa-check" style="color:var(--accent);"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Secure Payments</h6>
                                    <small style="color:var(--text-secondary);">Mobile money payments verified manually</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <a href="<?= BASE_URL ?>/browse.php" class="btn btn-primary-custom me-2">
                        <i class="fas fa-compass me-2"></i>Browse Projects
                    </a>
                    <a href="<?= getWhatsAppLink() ?>" class="btn btn-whatsapp" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
