<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
$db = getDB();

$userId = $_SESSION['user_id'];
$projectId = intval($_GET['project'] ?? 0);

if (!$projectId) redirect('/user/purchases.php');

// Verify user has purchased this project
$stmt = $db->prepare("SELECT o.id FROM orders o WHERE o.user_id = ? AND o.project_id = ? AND o.status = 'approved' LIMIT 1");
$stmt->execute([$userId, $projectId]);
if (!$stmt->fetch()) {
    redirect('/user/purchases.php');
}

// Check if already reviewed
$stmt = $db->prepare("SELECT id FROM reviews WHERE user_id = ? AND project_id = ?");
$stmt->execute([$userId, $projectId]);
if ($stmt->fetch()) {
    $_SESSION['error'] = 'You have already reviewed this project.';
    redirect('/user/purchases.php');
}

$project = $db->prepare("SELECT * FROM projects WHERE id = ?");
$project->execute([$projectId]);
$project = $project->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $rating = intval($_POST['rating'] ?? 0);
        $comment = sanitize($_POST['comment'] ?? '');
        
        if ($rating < 1 || $rating > 5) {
            $error = 'Please select a valid rating (1-5).';
        } else {
            $db->prepare("INSERT INTO reviews (user_id, project_id, rating, comment) VALUES (?, ?, ?, ?)")->execute([$userId, $projectId, $rating, $comment]);
            
            header("Location: " . BASE_URL . "/user/purchases.php?msg=reviewed");
            exit;
        }
    }
}

$pageTitle = 'Write Review';
include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="dashboard-card">
                    <h4 class="mb-1">Write a Review</h4>
                    <p style="color:var(--text-secondary);margin-bottom:1.5rem;">For: <strong style="color:var(--text-main);"><?= sanitize($project['title']) ?></strong></p>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;border-radius:8px;font-size:0.85rem;">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="admin-form">
                        <?= csrfField() ?>
                        <div class="form-group">
                            <label>Rating *</label>
                            <select name="rating" class="form-control" required>
                                <option value="">Select rating</option>
                                <option value="5">5 - Excellent</option>
                                <option value="4">4 - Very Good</option>
                                <option value="3">3 - Good</option>
                                <option value="2">2 - Fair</option>
                                <option value="1">1 - Poor</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Your Review</label>
                            <textarea name="comment" class="form-control" rows="5" placeholder="Share your experience with this project..."><?= sanitize($_POST['comment'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="fas fa-paper-plane me-2"></i>Submit Review
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
