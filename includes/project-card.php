<div class="project-card">
    <div class="project-card-img">
        <?php if (!empty($project['thumbnail'])): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= $project['thumbnail'] ?>" alt="<?= sanitize($project['title']) ?>">
        <?php else: ?>
            <div class="d-flex align-items-center justify-content-center h-100" style="background:var(--bg-secondary);">
                <i class="fas fa-code" style="font-size:3rem;color:var(--accent);opacity:0.3;"></i>
            </div>
        <?php endif; ?>
        <div class="project-card-badges">
            <?php if ($project['is_featured']): ?>
                <span class="badge-featured"><i class="fas fa-star me-1"></i>Featured</span>
            <?php endif; ?>
            <?php if ($project['is_trending']): ?>
                <span class="badge-trending"><i class="fas fa-fire me-1"></i>Trending</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="project-card-body">
        <div class="project-card-title"><?= sanitize($project['title']) ?></div>
        <div class="project-card-desc"><?= sanitize($project['short_description']) ?></div>
        <div class="project-card-tech">
            <?php 
            $techs = explode(',', $project['technologies'] ?? '');
            foreach (array_slice($techs, 0, 3) as $tech): 
                $tech = trim($tech);
                if (!empty($tech)):
            ?>
                <span class="tech-badge"><?= sanitize($tech) ?></span>
            <?php endif; endforeach; ?>
        </div>
        <div class="project-card-meta">
            <div class="project-price">
                <?= formatPrice($project['sale_price'] ?: $project['price']) ?>
                <?php if ($project['sale_price'] && $project['sale_price'] < $project['price']): ?>
                    <span class="old-price"><?= formatPrice($project['price']) ?></span>
                <?php endif; ?>
            </div>
            <div class="project-stats">
                <span><i class="fas fa-star" style="color:#f59e0b;"></i> <?= number_format($project['rating_avg'], 1) ?></span>
                <span><i class="fas fa-shopping-cart"></i> <?= $project['sales_count'] ?></span>
            </div>
        </div>
    </div>
    <div class="project-card-actions">
        <?php $cardLiveDemo = safeExternalUrl(getProjectLiveDemoUrl($project)); ?>
        <?php if ($cardLiveDemo): ?>
            <a href="<?= htmlspecialchars($cardLiveDemo, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-custom">
                <i class="fas fa-eye me-1"></i>Demo
            </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/project.php?slug=<?= $project['slug'] ?>" class="btn btn-primary-custom">
            <i class="fas fa-info-circle me-1"></i>Details
        </a>
    </div>
</div>
