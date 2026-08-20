<?php
require_once __DIR__ . '/config/config.php';
$db = getDB();

$slug = sanitize($_GET['slug'] ?? '');
if (empty($slug)) redirect('/browse.php');

$stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.status = 'active'");
$stmt->execute([$slug]);
$project = $stmt->fetch();

if (!$project) redirect('/browse.php');

// Increment view count
$db->prepare("UPDATE projects SET view_count = view_count + 1 WHERE id = ?")->execute([$project['id']]);

// Get screenshots
$screenshotsStmt = $db->prepare("SELECT * FROM project_screenshots WHERE project_id = ? ORDER BY sort_order ASC");
$screenshotsStmt->execute([$project['id']]);
$screenshots = $screenshotsStmt->fetchAll();

// Get reviews
$reviewsStmt = $db->prepare("SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.project_id = ? AND r.status = 'approved' ORDER BY r.created_at DESC LIMIT 10");
$reviewsStmt->execute([$project['id']]);
$reviews = $reviewsStmt->fetchAll();

// Related projects
$relatedStmt = $db->prepare("SELECT p.*, c.name as category_name FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? AND p.status = 'active' ORDER BY RAND() LIMIT 3");
$relatedStmt->execute([$project['category_id'], $project['id']]);
$related = $relatedStmt->fetchAll();

$pageTitle = $project['title'];
$effectivePrice = $project['sale_price'] ?: $project['price'];

include __DIR__ . '/includes/header.php';
?>

<div class="project-detail-page">
    <div class="container">
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Gallery -->
                <div class="project-gallery mb-4">
                    <?php 
                    $mainImage = $project['thumbnail'] ? BASE_URL . '/uploads/' . $project['thumbnail'] : '';
                    if (!empty($screenshots)) {
                        $mainImage = BASE_URL . '/uploads/' . $screenshots[0]['image_path'];
                    }
                    ?>
                    <img id="gallery-main" src="<?= $mainImage ?>" alt="<?= sanitize($project['title']) ?>" style="<?= $mainImage ? '' : 'display:flex;align-items:center;justify-content:center;background:var(--bg-secondary);' ?>">
                    <?php if (!empty($screenshots)): ?>
                        <div class="project-gallery-thumbs">
                            <?php if ($project['thumbnail']): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= $project['thumbnail'] ?>" data-full="<?= BASE_URL ?>/uploads/<?= $project['thumbnail'] ?>" class="gallery-thumb" onclick="document.getElementById('gallery-main').src=this.getAttribute('data-full')">
                            <?php endif; ?>
                            <?php foreach ($screenshots as $ss): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= $ss['image_path'] ?>" data-full="<?= BASE_URL ?>/uploads/<?= $ss['image_path'] ?>" class="gallery-thumb" onclick="document.getElementById('gallery-main').src=this.getAttribute('data-full')">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php include __DIR__ . '/includes/project-demos.php'; ?>
                
                <!-- Project Info Tabs -->
                <div class="dashboard-card mb-4">
                    <h2 style="font-size:1.5rem;font-weight:700;margin-bottom:0.5rem;"><?= sanitize($project['title']) ?></h2>
                    <p style="color:var(--text-secondary);margin-bottom:1.5rem;"><?= sanitize($project['short_description']) ?></p>
                    
                    <ul class="nav nav-tabs" style="border-color:var(--border);" id="projectTabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#description" style="color:var(--text-secondary);border:none;background:none;">Description</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#features" style="color:var(--text-secondary);border:none;background:none;">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#requirements" style="color:var(--text-secondary);border:none;background:none;">Requirements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#reviews-tab" style="color:var(--text-secondary);border:none;background:none;">Reviews (<?= count($reviews) ?>)</a>
                        </li>
                    </ul>
                    
                    <div class="tab-content pt-3">
                        <div class="tab-pane fade show active" id="description">
                            <div style="color:var(--text-secondary);line-height:1.8;">
                                <?= nl2br(sanitize($project['full_description'])) ?>
                            </div>
                            <?php if ($project['installation_guide']): ?>
                                <h5 class="mt-4 mb-2">Installation Guide</h5>
                                <div style="color:var(--text-secondary);line-height:1.8;">
                                    <?= nl2br(sanitize($project['installation_guide'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane fade" id="features">
                            <div style="color:var(--text-secondary);line-height:2;">
                                <?= nl2br(sanitize($project['features'])) ?>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="requirements">
                            <div style="color:var(--text-secondary);line-height:2;">
                                <?= nl2br(sanitize($project['requirements'] ?: 'No specific requirements listed.')) ?>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reviews-tab">
                            <?php if (empty($reviews)): ?>
                                <p style="color:var(--text-secondary);">No reviews yet for this project.</p>
                            <?php else: ?>
                                <?php foreach ($reviews as $review): ?>
                                    <div class="review-card mb-3">
                                        <div class="stars">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star<?= $i <= $review['rating'] ? '' : '-half-stroke' ?>" style="<?= $i <= $review['rating'] ? 'color:#f59e0b;' : 'color:var(--text-secondary);' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <p>"<?= sanitize($review['comment']) ?>"</p>
                                        <div class="reviewer">
                                            <div class="reviewer-avatar"><?= strtoupper(substr($review['user_name'], 0, 1)) ?></div>
                                            <div>
                                                <div class="reviewer-name"><?= sanitize($review['user_name']) ?></div>
                                                <div class="reviewer-date"><?= timeAgo($review['created_at']) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="project-info-card">
                    <div class="price-tag">
                        <?= formatPrice($effectivePrice) ?>
                        <?php if ($project['sale_price'] && $project['sale_price'] < $project['price']): ?>
                            <span style="font-size:1rem;color:var(--text-secondary);text-decoration:line-through;margin-left:0.5rem;"><?= formatPrice($project['price']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                    <a href="<?= BASE_URL ?>/payment.php?project=<?= $project['id'] ?>" class="btn btn-primary-custom w-100 mb-3">
                        <i class="fas fa-shopping-cart me-2"></i>Buy Now
                    </a>
                    <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" class="btn btn-primary-custom w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Buy
                    </a>
                    <?php endif; ?>
                    <a href="<?= getWhatsAppLink('Hello, I want to buy: ' . $project['title'] . ' (' . formatPrice($effectivePrice) . ')') ?>" class="btn btn-whatsapp w-100 mb-4" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
                    </a>
                    
                    <ul class="project-meta-list">
                        <li><span class="meta-label">Category</span><span class="meta-value"><?= sanitize($project['category_name']) ?></span></li>
                        <li><span class="meta-label">Version</span><span class="meta-value"><?= sanitize($project['version']) ?></span></li>
                        <?php if ($project['file_size']): ?>
                            <li><span class="meta-label">File Size</span><span class="meta-value"><?= sanitize($project['file_size']) ?></span></li>
                        <?php endif; ?>
                        <li><span class="meta-label">Sales</span><span class="meta-value"><?= $project['sales_count'] ?></span></li>
                        <li><span class="meta-label">Rating</span><span class="meta-value"><i class="fas fa-star" style="color:#f59e0b;"></i> <?= number_format($project['rating_avg'], 1) ?> (<?= $project['rating_count'] ?>)</span></li>
                        <li><span class="meta-label">Updated</span><span class="meta-value"><?= date('M d, Y', strtotime($project['updated_at'])) ?></span></li>
                    </ul>
                    
                    <?php if ($project['technologies']): ?>
                        <h6 class="mt-3 mb-2" style="font-size:0.85rem;color:var(--text-secondary);">Technologies</h6>
                        <div class="project-card-tech">
                            <?php foreach (explode(',', $project['technologies']) as $tech): ?>
                                <span class="tech-badge"><?= sanitize(trim($tech)) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($project['admin_demo_url']): ?>
                        <div class="mt-2 p-2" style="background:var(--bg-secondary);border-radius:8px;font-size:0.8rem;">
                            <strong>Admin Demo:</strong><br>
                            <a href="<?= htmlspecialchars($project['admin_demo_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" style="color:var(--accent);"><?= sanitize($project['admin_demo_url']) ?></a><br>
                            <?php if ($project['admin_demo_user']): ?>
                                User: <code><?= sanitize($project['admin_demo_user']) ?></code> | Pass: <code><?= sanitize($project['admin_demo_pass']) ?></code>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($project['user_demo_url']): ?>
                        <div class="mt-2 p-2" style="background:var(--bg-secondary);border-radius:8px;font-size:0.8rem;">
                            <strong>User Demo:</strong><br>
                            <a href="<?= htmlspecialchars($project['user_demo_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" style="color:var(--accent);"><?= sanitize($project['user_demo_url']) ?></a><br>
                            <?php if ($project['user_demo_user']): ?>
                                User: <code><?= sanitize($project['user_demo_user']) ?></code> | Pass: <code><?= sanitize($project['user_demo_pass']) ?></code>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Related Projects -->
        <?php if (!empty($related)): ?>
            <div class="mt-5">
                <h3 class="mb-4">Related Projects</h3>
                <div class="row g-4">
                    <?php foreach ($related as $project): ?>
                        <div class="col-md-6 col-lg-4">
                            <?php include __DIR__ . '/includes/project-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
