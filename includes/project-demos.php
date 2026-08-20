<?php
/**
 * Project demo section — include after $project is set.
 * Layout: YouTube → uploaded video → Live Demo button
 */
$liveDemoUrl = safeExternalUrl(getProjectLiveDemoUrl($project));
$youtubeEmbed = youtubeEmbedUrl($project['youtube_demo_url'] ?? '');
$hasDemoVideo = !empty($project['demo_video_file']);
$videoPath = $hasDemoVideo ? BASE_URL . '/uploads/' . $project['demo_video_file'] : '';
$videoExt = $hasDemoVideo ? strtolower(pathinfo($project['demo_video_file'], PATHINFO_EXTENSION)) : '';
$videoMime = match ($videoExt) {
    'webm' => 'video/webm',
    'mov' => 'video/quicktime',
    default => 'video/mp4',
};

if (!projectHasDemos($project)) {
    return;
}
?>

<section class="project-demos dashboard-card mb-4">
    <h3 class="project-demos-title">
        <i class="fas fa-play-circle me-2" style="color:var(--accent);"></i>Project Demos
    </h3>

    <?php if ($youtubeEmbed): ?>
        <div class="project-demo-youtube mb-4">
            <h6 class="demo-label">Video Walkthrough</h6>
            <div class="demo-video-wrapper demo-youtube-wrapper">
                <iframe
                    src="<?= htmlspecialchars($youtubeEmbed, ENT_QUOTES, 'UTF-8') ?>"
                    title="<?= sanitize($project['title']) ?> demo video"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                ></iframe>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($hasDemoVideo): ?>
        <div class="project-demo-uploaded mb-4">
            <h6 class="demo-label">Website Preview</h6>
            <div class="demo-video-wrapper">
                <video controls preload="metadata" playsinline class="demo-html5-video">
                    <source src="<?= htmlspecialchars($videoPath, ENT_QUOTES, 'UTF-8') ?>" type="<?= $videoMime ?>">
                    Your browser does not support HTML5 video.
                </video>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($liveDemoUrl): ?>
        <div class="project-demo-live">
            <a href="<?= htmlspecialchars($liveDemoUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-custom btn-lg">
                <i class="fas fa-external-link-alt me-2"></i>Live Demo
            </a>
        </div>
    <?php endif; ?>
</section>
