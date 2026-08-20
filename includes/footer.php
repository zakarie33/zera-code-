    </main>

    <footer class="site-footer" id="siteFooter">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <h3 class="brand-name">Zera<span>code</span></h3>
                        <p class="text-secondary-custom">Premium source codes and digital systems — code that builds businesses.</p>
                        <div class="footer-socials">
                            <a href="<?= getSetting('facebook_url') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?= getSetting('twitter_url') ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                            <a href="<?= getSetting('instagram_url') ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="<?= getSetting('github_url') ?>" target="_blank"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Marketplace</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/browse.php">Browse Projects</a></li>
                        <li><a href="<?= BASE_URL ?>/categories.php">Categories</a></li>
                        <li><a href="<?= BASE_URL ?>/browse.php?filter=featured">Featured</a></li>
                        <li><a href="<?= BASE_URL ?>/browse.php?filter=trending">Trending</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Company</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/about.php">About Us</a></li>
                        <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
                        <li><a href="<?= BASE_URL ?>/browse.php">All Projects</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">Contact & Support</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-envelope me-2"></i><?= getSetting('contact_email') ?></li>
                        <li><i class="fas fa-phone me-2"></i><?= getSetting('contact_phone') ?></li>
                        <li>
                            <a href="<?= getWhatsAppLink() ?>" class="btn btn-whatsapp-sm" target="_blank">
                                <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p><?= getSetting('footer_text') ?></p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="<?= getWhatsAppLink() ?>" class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
    <?php if (isset($extraJS)) echo $extraJS; ?>
</body>
</html>
