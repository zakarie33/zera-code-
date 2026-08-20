<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

$editId = intval($_GET['id'] ?? 0);
$project = null;
$screenshots = [];

if ($editId) {
    $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$editId]);
    $project = $stmt->fetch();
    if (!$project) redirect('/admin/projects.php');
    
    $ssStmt = $db->prepare("SELECT * FROM project_screenshots WHERE project_id = ? ORDER BY sort_order ASC");
    $ssStmt->execute([$editId]);
    $screenshots = $ssStmt->fetchAll();
}

$categories = $db->query("SELECT * FROM categories WHERE status = 'active' ORDER BY sort_order ASC")->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $data = [
            'category_id' => intval($_POST['category_id']),
            'title' => sanitize($_POST['title']),
            'slug' => slugify($_POST['title']),
            'short_description' => sanitize($_POST['short_description']),
            'full_description' => sanitize($_POST['full_description']),
            'features' => sanitize($_POST['features'] ?? ''),
            'requirements' => sanitize($_POST['requirements'] ?? ''),
            'installation_guide' => sanitize($_POST['installation_guide'] ?? ''),
            'price' => floatval($_POST['price']),
            'sale_price' => !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : null,
            'version' => sanitize($_POST['version'] ?? '1.0'),
            'technologies' => sanitize($_POST['technologies'] ?? ''),
            'tags' => sanitize($_POST['tags'] ?? ''),
            'live_demo_url' => sanitize($_POST['live_demo_url'] ?? ''),
            'youtube_demo_url' => sanitize($_POST['youtube_demo_url'] ?? ''),
            'demo_url' => sanitize($_POST['live_demo_url'] ?? ''),
            'admin_demo_url' => sanitize($_POST['admin_demo_url'] ?? ''),
            'admin_demo_user' => sanitize($_POST['admin_demo_user'] ?? ''),
            'admin_demo_pass' => sanitize($_POST['admin_demo_pass'] ?? ''),
            'user_demo_url' => sanitize($_POST['user_demo_url'] ?? ''),
            'user_demo_user' => sanitize($_POST['user_demo_user'] ?? ''),
            'user_demo_pass' => sanitize($_POST['user_demo_pass'] ?? ''),
            'file_size' => sanitize($_POST['file_size'] ?? ''),
            'status' => sanitize($_POST['status'] ?? 'active'),
        ];
        
        if (empty($data['title']) || empty($data['short_description']) || empty($data['full_description']) || !$data['price'] || !$data['category_id']) {
            $error = 'Please fill in all required fields.';
        } else {
            if (!empty($_FILES['thumbnail']['name'])) {
                $thumb = uploadFile($_FILES['thumbnail'], 'projects');
                if ($thumb) $data['thumbnail'] = $thumb;
            }
            
            if (!empty($_FILES['project_file']['name'])) {
                $zip = uploadZip($_FILES['project_file']);
                if ($zip) {
                    $data['file_path'] = $zip;
                } else {
                    $error = 'Failed to upload ZIP file. Only .zip files allowed (max 500MB).';
                }
            }

            if (empty($error) && !empty($_FILES['demo_video_file']['name'])) {
                $demoVideo = uploadDemoVideo($_FILES['demo_video_file']);
                if ($demoVideo) {
                    $data['demo_video_file'] = $demoVideo;
                } else {
                    $error = 'Failed to upload demo video. Allowed: MP4, WebM, MOV (max 100MB).';
                }
            }
            
            if (empty($error)) {
                if ($editId) {
                    $fields = [];
                    $values = [];
                    foreach ($data as $key => $value) {
                        $fields[] = "$key = ?";
                        $values[] = $value;
                    }
                    $values[] = $editId;
                    $sql = "UPDATE projects SET " . implode(', ', $fields) . " WHERE id = ?";
                    $db->prepare($sql)->execute($values);
                } else {
                    $columns = implode(', ', array_keys($data));
                    $placeholders = implode(', ', array_fill(0, count($data), '?'));
                    $sql = "INSERT INTO projects ($columns) VALUES ($placeholders)";
                    $db->prepare($sql)->execute(array_values($data));
                    $editId = $db->lastInsertId();
                }
                
                if (!empty($_FILES['screenshots']['name'][0])) {
                    foreach ($_FILES['screenshots']['name'] as $i => $name) {
                        if ($_FILES['screenshots']['error'][$i] === UPLOAD_ERR_OK) {
                            $file = [
                                'name' => $_FILES['screenshots']['name'][$i],
                                'type' => $_FILES['screenshots']['type'][$i],
                                'tmp_name' => $_FILES['screenshots']['tmp_name'][$i],
                                'error' => $_FILES['screenshots']['error'][$i],
                                'size' => $_FILES['screenshots']['size'][$i],
                            ];
                            $ssPath = uploadFile($file, 'screenshots');
                            if ($ssPath) {
                                $db->prepare("INSERT INTO project_screenshots (project_id, image_path, sort_order) VALUES (?, ?, ?)")->execute([$editId, $ssPath, $i]);
                            }
                        }
                    }
                }
                
                header("Location: " . BASE_URL . "/admin/projects.php?msg=saved");
                exit;
            }
        }
    }
}

$page = 'projects';
$autoSlug = slugify($project['title'] ?? $_POST['title'] ?? '');
include __DIR__ . '/includes/layout.php';
?>

<div class="project-form-page">
    <div class="project-form-toolbar">
        <div class="project-form-toolbar-info">
            <h2><?= $editId ? 'Edit Project' : 'Add New Project' ?></h2>
            <p><?= $editId ? 'Update marketplace listing' : 'Create a new marketplace listing' ?></p>
        </div>
        <div class="project-form-toolbar-actions">
            <a href="<?= BASE_URL ?>/admin/projects.php" class="btn btn-outline-custom btn-sm">Cancel</a>
            <button type="submit" form="projectForm" class="btn btn-primary-custom btn-sm">
                <i class="fas fa-save me-1"></i><?= $editId ? 'Update' : 'Create' ?>
            </button>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="form-alert form-alert-error">
            <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form project-form-compact" id="projectForm">
        <?= csrfField() ?>

        <!-- Basic Information -->
        <section class="form-section-card">
            <div class="form-section-head">
                <i class="fas fa-circle-info"></i>
                <h5>Basic Information</h5>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Project Title <span class="req">*</span></label>
                        <input type="text" name="title" class="form-control form-control-sm" value="<?= sanitize($project['title'] ?? $_POST['title'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Category <span class="req">*</span></label>
                        <select name="category_id" class="form-select form-control-sm" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($project['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= sanitize($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-field">
                        <label>Short Description <span class="req">*</span></label>
                        <textarea name="short_description" class="form-control form-control-sm" rows="2" required><?= sanitize($project['short_description'] ?? $_POST['short_description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing & Status -->
        <section class="form-section-card">
            <div class="form-section-head">
                <i class="fas fa-tags"></i>
                <h5>Pricing &amp; Status</h5>
            </div>
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="form-field">
                        <label>Price ($) <span class="req">*</span></label>
                        <input type="number" name="price" class="form-control form-control-sm" step="0.01" value="<?= $project['price'] ?? '' ?>" required>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="form-field">
                        <label>Sale Price ($)</label>
                        <input type="number" name="sale_price" class="form-control form-control-sm" step="0.01" value="<?= $project['sale_price'] ?? '' ?>" placeholder="Optional">
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="form-field">
                        <label>Version</label>
                        <input type="text" name="version" class="form-control form-control-sm" value="<?= sanitize($project['version'] ?? '1.0') ?>">
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="form-field">
                        <label>File Size</label>
                        <input type="text" name="file_size" class="form-control form-control-sm" placeholder="e.g. 25 MB" value="<?= sanitize($project['file_size'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Status</label>
                        <select name="status" class="form-select form-control-sm">
                            <option value="active" <?= ($project['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="draft" <?= ($project['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="inactive" <?= ($project['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Technologies</label>
                        <input type="text" name="technologies" class="form-control form-control-sm" placeholder="PHP, MySQL, Bootstrap" value="<?= sanitize($project['technologies'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Tags</label>
                        <input type="text" name="tags" class="form-control form-control-sm" placeholder="pos, erp, dashboard" value="<?= sanitize($project['tags'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </section>

        <!-- Project Details -->
        <section class="form-section-card">
            <div class="form-section-head">
                <i class="fas fa-file-lines"></i>
                <h5>Project Details</h5>
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-field">
                        <label>Full Description <span class="req">*</span></label>
                        <textarea name="full_description" class="form-control form-control-sm" rows="5" required><?= sanitize($project['full_description'] ?? $_POST['full_description'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-field">
                        <label>Features <span class="hint">(one per line)</span></label>
                        <textarea name="features" class="form-control form-control-sm" rows="4"><?= sanitize($project['features'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Requirements</label>
                        <textarea name="requirements" class="form-control form-control-sm" rows="4"><?= sanitize($project['requirements'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Installation Guide</label>
                        <textarea name="installation_guide" class="form-control form-control-sm" rows="4"><?= sanitize($project['installation_guide'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </section>

        <!-- Demo Settings -->
        <section class="form-section-card">
            <div class="form-section-head">
                <i class="fas fa-play-circle"></i>
                <h5>Demo Settings</h5>
                <span class="form-section-badge">Optional</span>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Live Demo URL</label>
                        <input type="url" name="live_demo_url" class="form-control form-control-sm" placeholder="https://demo.example.com" value="<?= sanitize($project['live_demo_url'] ?? $project['demo_url'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>YouTube Demo URL</label>
                        <input type="url" name="youtube_demo_url" class="form-control form-control-sm" placeholder="https://youtube.com/watch?v=..." value="<?= sanitize($project['youtube_demo_url'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-field">
                        <label>Upload Demo Video</label>
                        <input type="file" name="demo_video_file" class="form-control form-control-sm" accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov">
                        <span class="field-hint">MP4, WebM, MOV — max 100MB</span>
                        <?php if (!empty($project['demo_video_file'])): ?>
                            <div class="file-badge"><i class="fas fa-check-circle"></i> <?= sanitize(basename($project['demo_video_file'])) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="form-subsection">
                <h6>Panel Demo Credentials</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-field">
                            <label>Admin Demo URL</label>
                            <input type="url" name="admin_demo_url" class="form-control form-control-sm" value="<?= sanitize($project['admin_demo_url'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-field">
                            <label>Admin Username</label>
                            <input type="text" name="admin_demo_user" class="form-control form-control-sm" value="<?= sanitize($project['admin_demo_user'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-field">
                            <label>Admin Password</label>
                            <input type="text" name="admin_demo_pass" class="form-control form-control-sm" value="<?= sanitize($project['admin_demo_pass'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-field">
                            <label>User Demo URL</label>
                            <input type="url" name="user_demo_url" class="form-control form-control-sm" value="<?= sanitize($project['user_demo_url'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-field">
                            <label>User Username</label>
                            <input type="text" name="user_demo_user" class="form-control form-control-sm" value="<?= sanitize($project['user_demo_user'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-field">
                            <label>User Password</label>
                            <input type="text" name="user_demo_pass" class="form-control form-control-sm" value="<?= sanitize($project['user_demo_pass'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Media & Files -->
        <section class="form-section-card">
            <div class="form-section-head">
                <i class="fas fa-photo-film"></i>
                <h5>Media &amp; Files</h5>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Thumbnail Image</label>
                        <input type="file" name="thumbnail" class="form-control form-control-sm" accept="image/*">
                        <?php if (!empty($project['thumbnail'])): ?>
                            <div class="thumb-preview">
                                <img src="<?= BASE_URL ?>/uploads/<?= $project['thumbnail'] ?>" alt="Thumbnail">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Project ZIP File</label>
                        <input type="file" name="project_file" class="form-control form-control-sm" accept=".zip">
                        <?php if (!empty($project['file_path'])): ?>
                            <div class="file-badge"><i class="fas fa-check-circle"></i> ZIP file uploaded</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-field">
                        <label>Screenshots <span class="hint">(multiple)</span></label>
                        <input type="file" name="screenshots[]" class="form-control form-control-sm" accept="image/*" multiple>
                        <?php if (!empty($screenshots)): ?>
                            <div class="screenshots-preview">
                                <?php foreach ($screenshots as $ss): ?>
                                    <img src="<?= BASE_URL ?>/uploads/<?= $ss['image_path'] ?>" alt="Screenshot">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- SEO -->
        <section class="form-section-card form-section-seo">
            <div class="form-section-head">
                <i class="fas fa-magnifying-glass"></i>
                <h5>SEO <span class="form-section-badge">Optional</span></h5>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-field">
                        <label>URL Slug</label>
                        <input type="text" class="form-control form-control-sm" value="<?= sanitize($autoSlug) ?>" readonly disabled>
                        <span class="field-hint">Auto-generated from project title on save</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-field">
                        <label>Search Tags</label>
                        <input type="text" class="form-control form-control-sm" value="<?= sanitize($project['tags'] ?? '') ?>" readonly disabled>
                        <span class="field-hint">Uses Tags field above for marketplace search</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="project-form-footer">
            <a href="<?= BASE_URL ?>/admin/projects.php" class="btn btn-outline-custom btn-sm">Cancel</a>
            <button type="submit" class="btn btn-primary-custom btn-sm">
                <i class="fas fa-save me-1"></i><?= $editId ? 'Update Project' : 'Create Project' ?>
            </button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
