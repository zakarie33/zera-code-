<?php
require_once __DIR__ . '/config/config.php';
$db = getDB();

// Fetch featured projects
$featuredStmt = $db->query("SELECT p.*, c.name as category_name FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 AND p.status = 'active' ORDER BY p.created_at DESC LIMIT 6");
$featured = $featuredStmt->fetchAll();

// Fetch trending projects
$trendingStmt = $db->query("SELECT p.*, c.name as category_name FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_trending = 1 AND p.status = 'active' ORDER BY p.sales_count DESC LIMIT 6");
$trending = $trendingStmt->fetchAll();

// Fetch categories
$categoriesStmt = $db->query("SELECT c.*, (SELECT COUNT(*) FROM projects WHERE category_id = c.id AND status = 'active') as project_count FROM categories c WHERE c.status = 'active' ORDER BY c.sort_order ASC LIMIT 12");
$categories = $categoriesStmt->fetchAll();

// Stats
$totalProjects = $db->query("SELECT COUNT(*) FROM projects WHERE status = 'active'")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalSales = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'approved'")->fetchColumn();
$totalDownloads = $db->query("SELECT SUM(download_count) FROM downloads")->fetchColumn() ?: 0;

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-grid"></div>
    <div class="floating-elements">
        <div class="float-item"><i class="fab fa-php"></i></div>
        <div class="float-item"><i class="fab fa-laravel"></i></div>
        <div class="float-item"><i class="fab fa-js"></i></div>
        <div class="float-item"><i class="fab fa-python"></i></div>
        <div class="float-item"><i class="fas fa-database"></i></div>
        <div class="float-item"><i class="fas fa-code"></i></div>
    </div>
    <div class="hero-content">
        <div class="hero-badge">
            <i class="fas fa-bolt"></i>
            <span>Premium Digital Marketplace</span>
        </div>
        <h1 class="hero-title">
            Build Faster With <span class="highlight">Zeracode</span>
        </h1>
        <p class="hero-subtitle">
            Premium source codes and digital systems — code that builds businesses.
        </p>
        <div class="hero-search">
            <form action="<?= BASE_URL ?>/browse.php" method="GET">
                <input type="text" name="search" placeholder="Search projects, systems, templates...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        <div class="hero-buttons">
            <a href="<?= BASE_URL ?>/browse.php" class="btn btn-primary-custom btn-lg">
                <i class="fas fa-compass me-2"></i>Explore Projects
            </a>
            <a href="<?= getWhatsAppLink('Hello, I want to know more about Zeracode') ?>" class="btn btn-whatsapp btn-lg" target="_blank">
                <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
            </a>
        </div>
    </div>
</section>

<!-- Featured Projects -->
<section class="section" style="background:var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <h2>Featured Projects</h2>
            <div class="section-divider"></div>
            <p>Hand-picked premium projects by our team</p>
        </div>
        <div class="row g-4">
            <?php if (empty($featured)): ?>
                <div class="col-12 text-center">
                    <p class="text-secondary-custom">No featured projects yet. Check back soon!</p>
                </div>
            <?php else: ?>
                <?php foreach ($featured as $project): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php include __DIR__ . '/includes/project-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>/browse.php?filter=featured" class="btn btn-outline-custom">View All Featured <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<!-- Trending Systems -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Trending Systems</h2>
            <div class="section-divider"></div>
            <p>Most popular projects loved by developers</p>
        </div>
        <div class="row g-4">
            <?php if (empty($trending)): ?>
                <div class="col-12 text-center">
                    <p class="text-secondary-custom">No trending projects yet. Check back soon!</p>
                </div>
            <?php else: ?>
                <?php foreach ($trending as $project): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php include __DIR__ . '/includes/project-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Top Categories -->
<section class="section" style="background:var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <h2>Top Categories</h2>
            <div class="section-divider"></div>
            <p>Browse by category to find exactly what you need</p>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                    <a href="<?= BASE_URL ?>/browse.php?category=<?= $cat['slug'] ?>" class="category-card d-block">
                        <i class="<?= $cat['icon'] ?>"></i>
                        <h5><?= sanitize($cat['name']) ?></h5>
                        <p><?= $cat['project_count'] ?> projects</p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Zeracode -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose Zeracode?</h2>
            <div class="section-divider"></div>
            <p>We deliver quality that speaks for itself</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-code"></i></div>
                    <h5>Production-Ready Code</h5>
                    <p>All projects are tested and production-ready with clean, documented code.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-headset"></i></div>
                    <h5>24/7 WhatsApp Support</h5>
                    <p>Get instant help via WhatsApp. We're always here to assist you.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-shield-halved"></i></div>
                    <h5>Secure Transactions</h5>
                    <p>All payments are verified and downloads are secured with protection.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-rocket"></i></div>
                    <h5>Instant Delivery</h5>
                    <p>Get access to your project files immediately after payment approval.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-book"></i></div>
                    <h5>Documentation Included</h5>
                    <p>Every project comes with installation guides and full documentation.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="icon"><i class="fas fa-sync"></i></div>
                    <h5>Free Updates</h5>
                    <p>Receive updates and bug fixes for all your purchased projects.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How Payment Works -->
<section class="section" style="background:var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <h2>How Payment Works</h2>
            <div class="section-divider"></div>
            <p>Simple and secure payment process</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="payment-step">
                    <div class="step-num">1</div>
                    <h5>Choose Project</h5>
                    <p>Browse and select the project you want to buy</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="payment-step">
                    <div class="step-num">2</div>
                    <h5>Place Order</h5>
                    <p>Click Buy Now and create your order</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="payment-step">
                    <div class="step-num">3</div>
                    <h5>Send Payment</h5>
                    <p>Send payment via EVC, Zaad, or Sahal</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="payment-step">
                    <div class="step-num">4</div>
                    <h5>Download</h5>
                    <p>Get instant download access after verification</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technologies We Support -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Technologies We Support</h2>
            <div class="section-divider"></div>
            <p>Projects built with the latest technologies</p>
        </div>
        <div class="tech-grid">
            <div class="tech-item"><i class="fab fa-php"></i><span>PHP</span></div>
            <div class="tech-item"><i class="fab fa-laravel"></i><span>Laravel</span></div>
            <div class="tech-item"><i class="fab fa-js"></i><span>JavaScript</span></div>
            <div class="tech-item"><i class="fab fa-react"></i><span>React</span></div>
            <div class="tech-item"><i class="fab fa-vuejs"></i><span>Vue.js</span></div>
            <div class="tech-item"><i class="fab fa-node-js"></i><span>Node.js</span></div>
            <div class="tech-item"><i class="fab fa-python"></i><span>Python</span></div>
            <div class="tech-item"><i class="fas fa-mobile-alt"></i><span>Flutter</span></div>
            <div class="tech-item"><i class="fab fa-android"></i><span>Android</span></div>
            <div class="tech-item"><i class="fas fa-database"></i><span>MySQL</span></div>
            <div class="tech-item"><i class="fab fa-bootstrap"></i><span>Bootstrap</span></div>
            <div class="tech-item"><i class="fab fa-css3-alt"></i><span>Tailwind</span></div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="section" style="background:var(--bg-secondary);">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalProjects ?>" data-suffix="+">0</div>
                    <div class="stat-label">Projects</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalUsers ?>" data-suffix="+">0</div>
                    <div class="stat-label">Users</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalSales ?>" data-suffix="+">0</div>
                    <div class="stat-label">Sales</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalDownloads ?>" data-suffix="+">0</div>
                    <div class="stat-label">Downloads</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <div class="section-divider"></div>
            <p>Got questions? We've got answers.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I purchase a project?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Simply browse our projects, click "Buy Now", and follow the payment instructions. Send payment via EVC Plus, Zaad, or Sahal, then submit your transaction details. Once verified, you'll get instant download access.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept EVC Plus, Zaad, Sahal, eDahab, and bank transfers. All payments are manually verified for security.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Do I get support after purchasing?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! Every purchase includes WhatsApp support for installation help and basic questions. We're available 24/7 to help you get started.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Can I get a refund?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Since these are digital products, refunds are handled on a case-by-case basis. Contact us via WhatsApp if you have any issues with your purchase.
                            </div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Are these projects original and licensed?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely. All projects are original, developed by our team, and come with a single-use license for your business or personal use.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="section" style="background:var(--bg-secondary);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="newsletter-section">
                    <h3 class="mb-2">Stay Updated</h3>
                    <p class="text-secondary-custom mb-4">Get notified about new projects and exclusive deals.</p>
                    <div class="newsletter-form">
                        <input type="email" placeholder="Enter your email" class="form-control-dark">
                        <button class="btn btn-primary-custom">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
