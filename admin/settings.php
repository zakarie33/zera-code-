<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $settingsToUpdate = [
            'site_name', 'site_tagline', 'site_description',
            'whatsapp_number', 'evc_number', 'zaad_number', 'sahal_number', 'edahab_number',
            'bank_name', 'bank_account',
            'contact_email', 'contact_phone',
            'facebook_url', 'twitter_url', 'instagram_url', 'github_url',
            'footer_text', 'currency', 'currency_symbol'
        ];
        
        foreach ($settingsToUpdate as $key) {
            if (isset($_POST[$key])) {
                $value = sanitize($_POST[$key]);
                $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?")->execute([$key, $value, $value]);
            }
        }
        
        $success = 'Settings updated successfully.';
    }
}

$page = 'settings';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header">
    <h2>Settings</h2>
    <p>Manage website configuration</p>
</div>

<?php if ($success): ?>
    <script>document.addEventListener('DOMContentLoaded', () => showToast('<?= $success ?>'));</script>
<?php endif; ?>

<form method="POST" class="admin-form">
    <?= csrfField() ?>
    
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="dashboard-card mb-4">
                <h5 class="mb-3">General Settings</h5>
                <div class="form-group">
                    <label>Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="<?= getSetting('site_name') ?>">
                </div>
                <div class="form-group">
                    <label>Tagline</label>
                    <input type="text" name="site_tagline" class="form-control" value="<?= getSetting('site_tagline') ?>">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="site_description" class="form-control" rows="3"><?= getSetting('site_description') ?></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Currency</label>
                            <input type="text" name="currency" class="form-control" value="<?= getSetting('currency') ?>">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Currency Symbol</label>
                            <input type="text" name="currency_symbol" class="form-control" value="<?= getSetting('currency_symbol') ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Footer Text</label>
                    <input type="text" name="footer_text" class="form-control" value="<?= getSetting('footer_text') ?>">
                </div>
            </div>
            
            <div class="dashboard-card mb-4">
                <h5 class="mb-3">Contact Information</h5>
                <div class="form-group">
                    <label>WhatsApp Number</label>
                    <?php
                    $whatsappNumber = getSetting('whatsapp_number');
                    if (empty($whatsappNumber) || strpos($whatsappNumber, 'X') !== false) {
                        $whatsappNumber = '+252672024315';
                    }
                    ?>
                    <input type="text" name="whatsapp_number" class="form-control" placeholder="+252672024315" value="<?= htmlspecialchars($whatsappNumber, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label>Contact Email</label>
                    <input type="email" name="contact_email" class="form-control" value="<?= getSetting('contact_email') ?>">
                </div>
                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="text" name="contact_phone" class="form-control" value="<?= getSetting('contact_phone') ?>">
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="dashboard-card mb-4">
                <h5 class="mb-3">Payment Numbers</h5>
                <div class="form-group">
                    <label>EVC Plus Number</label>
                    <input type="text" name="evc_number" class="form-control" value="<?= getSetting('evc_number') ?>">
                </div>
                <div class="form-group">
                    <label>Zaad Number</label>
                    <input type="text" name="zaad_number" class="form-control" value="<?= getSetting('zaad_number') ?>">
                </div>
                <div class="form-group">
                    <label>Sahal Number</label>
                    <input type="text" name="sahal_number" class="form-control" value="<?= getSetting('sahal_number') ?>">
                </div>
                <div class="form-group">
                    <label>eDahab Number</label>
                    <input type="text" name="edahab_number" class="form-control" value="<?= getSetting('edahab_number') ?>">
                </div>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="<?= getSetting('bank_name') ?>">
                </div>
                <div class="form-group">
                    <label>Bank Account</label>
                    <input type="text" name="bank_account" class="form-control" value="<?= getSetting('bank_account') ?>">
                </div>
            </div>
            
            <div class="dashboard-card mb-4">
                <h5 class="mb-3">Social Links</h5>
                <div class="form-group">
                    <label>Facebook URL</label>
                    <input type="url" name="facebook_url" class="form-control" value="<?= getSetting('facebook_url') ?>">
                </div>
                <div class="form-group">
                    <label>Twitter URL</label>
                    <input type="url" name="twitter_url" class="form-control" value="<?= getSetting('twitter_url') ?>">
                </div>
                <div class="form-group">
                    <label>Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" value="<?= getSetting('instagram_url') ?>">
                </div>
                <div class="form-group">
                    <label>GitHub URL</label>
                    <input type="url" name="github_url" class="form-control" value="<?= getSetting('github_url') ?>">
                </div>
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary-custom">
        <i class="fas fa-save me-2"></i>Save Settings
    </button>
</form>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
