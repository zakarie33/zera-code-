<?php
$pageTitle = 'My Downloads';
require_once __DIR__ . '/../config/config.php';
requireLogin();
$db = getDB();

$userId = $_SESSION['user_id'];
$downloads = $db->prepare("
    SELECT d.*, p.title as project_title, p.thumbnail, p.slug, p.version, o.order_number 
    FROM downloads d 
    JOIN projects p ON d.project_id = p.id 
    JOIN orders o ON d.order_id = o.id 
    WHERE d.user_id = ? 
    ORDER BY d.created_at DESC
");
$downloads->execute([$userId]);
$downloads = $downloads->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-page">
    <div class="container">
        <div class="mb-4">
            <h2 style="font-weight:700;">My Downloads</h2>
            <p style="color:var(--text-secondary);">Access your purchased project files</p>
        </div>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;border-radius:8px;font-size:0.85rem;margin-bottom:1rem;">
                <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if (empty($downloads)): ?>
            <div class="dashboard-card text-center py-5">
                <i class="fas fa-download" style="font-size:3rem;color:var(--text-secondary);opacity:0.3;"></i>
                <h5 class="mt-3" style="color:var(--text-secondary);">No downloads available</h5>
                <p class="text-secondary-custom">Purchase a project to get download access</p>
                <a href="<?= BASE_URL ?>/browse.php" class="btn btn-primary-custom">Browse Projects</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($downloads as $dl): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="dashboard-card">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <?php if ($dl['thumbnail']): ?>
                                    <img src="<?= BASE_URL ?>/uploads/<?= $dl['thumbnail'] ?>" style="width:60px;height:45px;object-fit:cover;border-radius:6px;">
                                <?php else: ?>
                                    <div style="width:60px;height:45px;border-radius:6px;background:var(--bg-secondary);display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-code" style="color:var(--accent);"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h6 class="mb-1" style="font-size:0.9rem;"><?= sanitize($dl['project_title']) ?></h6>
                                    <small style="color:var(--text-secondary);">v<?= $dl['version'] ?></small>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mb-3" style="font-size:0.8rem;color:var(--text-secondary);">
                                <span>Downloads: <?= $dl['download_count'] ?>/<?= $dl['max_downloads'] ?></span>
                                <span><?= $dl['last_downloaded_at'] ? timeAgo($dl['last_downloaded_at']) : 'Never' ?></span>
                            </div>
                            <?php if ($dl['max_downloads'] <= 0 || $dl['download_count'] < $dl['max_downloads']): ?>
                                <a href="<?= BASE_URL ?>/download.php?order=<?= $dl['order_id'] ?>" class="btn btn-primary-custom w-100">
                                    <i class="fas fa-download me-2"></i>Download
                                </a>
                            <?php else: ?>
                                <button class="btn btn-outline-custom w-100" disabled>
                                    <i class="fas fa-ban me-2"></i>Limit Reached
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
