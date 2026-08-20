<?php
$pageTitle = 'Payment';
require_once __DIR__ . '/config/config.php';
requireLogin();

$db = getDB();
$projectId = intval($_GET['project'] ?? 0);
$orderId = intval($_GET['order'] ?? 0);
$project = null;
$existingOrder = null;
$effectivePrice = 0;
$error = '';
$success = '';

if (!$projectId && !$orderId) {
    redirect('/browse.php');
}

if ($orderId) {
    $stmt = $db->prepare("SELECT o.*, p.title, p.thumbnail, p.slug, p.price, p.sale_price FROM orders o JOIN projects p ON o.project_id = p.id WHERE o.id = ? AND o.user_id = ?");
    $stmt->execute([$orderId, $_SESSION['user_id']]);
    $existingOrder = $stmt->fetch();
    if ($existingOrder) {
        $projectId = (int) $existingOrder['project_id'];
        $project = [
            'id' => $existingOrder['project_id'],
            'title' => $existingOrder['title'],
            'thumbnail' => $existingOrder['thumbnail'],
            'slug' => $existingOrder['slug'],
            'price' => $existingOrder['price'],
            'sale_price' => $existingOrder['sale_price'],
        ];
        $effectivePrice = (float) $existingOrder['amount'];
    }
}

if (!$projectId) {
    redirect('/browse.php');
}

if (empty($project)) {
    $stmt = $db->prepare("SELECT * FROM projects WHERE id = ? AND status = 'active'");
    $stmt->execute([$projectId]);
    $project = $stmt->fetch();
    if (!$project) {
        redirect('/browse.php');
    }
    $effectivePrice = (float) ($project['sale_price'] ?: $project['price']);
}

if (empty($existingOrder)) {
    $existingStmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? AND project_id = ? AND status IN ('pending', 'approved') ORDER BY created_at DESC LIMIT 1");
    $existingStmt->execute([$_SESSION['user_id'], $projectId]);
    $existingOrder = $existingStmt->fetch();
}

if (!$existingOrder && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    try {
        $orderNumber = generateOrderNumber();
        $stmt = $db->prepare("INSERT INTO orders (order_number, user_id, project_id, amount, payment_method, status) VALUES (?, ?, ?, ?, 'evc_plus', 'pending')");
        $stmt->execute([$orderNumber, $_SESSION['user_id'], $projectId, $effectivePrice]);
        $orderId = (int) $db->lastInsertId();

        $existingStmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $existingStmt->execute([$orderId]);
        $existingOrder = $existingStmt->fetch();

        if ($existingOrder) {
            addNotification(
                $_SESSION['user_id'],
                'Order Created',
                "Order $orderNumber created. Complete payment to unlock your download.",
                'order',
                BASE_URL . '/payment.php?order=' . $orderId
            );
        }
    } catch (PDOException $e) {
        $error = 'Could not create order. Please try again or contact support.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $existingOrder && $existingOrder['status'] === 'pending') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $paymentMethod = sanitize($_POST['payment_method'] ?? '');
        $transactionId = sanitize($_POST['transaction_id'] ?? '');
        $senderPhone = sanitize($_POST['sender_phone'] ?? '');

        $validMethods = ['evc_plus', 'zaad', 'sahal', 'edahab', 'bank_transfer'];

        if (empty($paymentMethod) || !in_array($paymentMethod, $validMethods, true)) {
            $error = 'Please select a valid payment method.';
        } elseif (empty($transactionId)) {
            $error = 'Please enter the transaction ID.';
        } elseif (empty($senderPhone)) {
            $error = 'Please enter the sender phone number.';
        } else {
            $screenshot = $existingOrder['payment_screenshot'];
            if (!empty($_FILES['screenshot']['name'])) {
                $uploaded = uploadFile($_FILES['screenshot'], 'payments');
                if ($uploaded) {
                    $screenshot = $uploaded;
                } else {
                    $error = 'Failed to upload screenshot. Only images allowed (max 10MB).';
                }
            }

            if (empty($error)) {
                $stmt = $db->prepare("UPDATE orders SET payment_method = ?, transaction_id = ?, sender_phone = ?, payment_screenshot = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$paymentMethod, $transactionId, $senderPhone, $screenshot, $existingOrder['id'], $_SESSION['user_id']]);

                addNotification(
                    $_SESSION['user_id'],
                    'Payment Submitted',
                    'Payment details for order ' . $existingOrder['order_number'] . ' submitted. Awaiting verification.',
                    'order',
                    BASE_URL . '/user/purchases.php'
                );

                $success = $existingOrder['order_number'];

                $existingStmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
                $existingStmt->execute([$existingOrder['id']]);
                $existingOrder = $existingStmt->fetch();
            }
        }
    }
}

$showPaymentForm = $existingOrder
    && $existingOrder['status'] === 'pending'
    && empty($success)
    && empty($existingOrder['transaction_id']);

$paymentSubmitted = $existingOrder
    && $existingOrder['status'] === 'pending'
    && !empty($existingOrder['transaction_id']);

include __DIR__ . '/includes/header.php';
?>

<div class="payment-page">
    <div class="container">
        <div class="payment-page-header">
            <h1>Complete Payment</h1>
            <?php if ($existingOrder): ?>
                <p>Order <span class="order-id"><?= sanitize($existingOrder['order_number']) ?></span></p>
            <?php endif; ?>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7 col-xl-6">
                <?php if (!$existingOrder && $error): ?>
                    <div class="payment-panel payment-status">
                        <i class="fas fa-exclamation-triangle status-icon error"></i>
                        <h4>Unable to Start Payment</h4>
                        <p><?= sanitize($error) ?></p>
                        <a href="<?= BASE_URL ?>/browse.php" class="btn btn-outline-custom btn-sm">Back to Projects</a>
                    </div>
                <?php elseif ($existingOrder && $existingOrder['status'] === 'approved'): ?>
                    <div class="payment-panel payment-status">
                        <i class="fas fa-check-circle status-icon success"></i>
                        <h4>You already own this project</h4>
                        <p>Download it from your dashboard.</p>
                        <a href="<?= BASE_URL ?>/user/downloads.php" class="btn btn-primary-custom btn-sm">Go to Downloads</a>
                    </div>
                <?php elseif ($success): ?>
                    <div class="payment-panel payment-status">
                        <i class="fas fa-check-circle status-icon success"></i>
                        <h4>Payment Submitted</h4>
                        <p>Order <strong><?= sanitize($success) ?></strong> — awaiting verification.</p>
                        <a href="<?= BASE_URL ?>/user/purchases.php" class="btn btn-primary-custom btn-sm">View My Orders</a>
                    </div>
                <?php elseif ($paymentSubmitted): ?>
                    <div class="payment-panel payment-status">
                        <i class="fas fa-clock status-icon pending"></i>
                        <h4>Awaiting Verification</h4>
                        <p>Order <strong><?= sanitize($existingOrder['order_number']) ?></strong> is being reviewed.</p>
                        <a href="<?= BASE_URL ?>/user/purchases.php" class="btn btn-outline-custom btn-sm">View My Orders</a>
                    </div>
                <?php elseif ($existingOrder): ?>
                    <div class="payment-panel">
                        <!-- Order summary -->
                        <div class="payment-order-row">
                            <?php if (!empty($project['thumbnail'])): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= sanitize($project['thumbnail']) ?>" alt="" class="payment-thumb">
                            <?php else: ?>
                                <div class="payment-thumb payment-thumb-placeholder"><i class="fas fa-code"></i></div>
                            <?php endif; ?>
                            <div class="payment-order-info">
                                <span class="payment-order-title"><?= sanitize($project['title']) ?></span>
                                <span class="payment-order-meta"><?= sanitize($existingOrder['order_number']) ?></span>
                            </div>
                            <div class="payment-order-price"><?= formatPrice($effectivePrice) ?></div>
                        </div>

                        <div class="payment-divider"></div>

                        <!-- Payment numbers -->
                        <div class="payment-section">
                            <h6 class="payment-section-title">Send <?= formatPrice($effectivePrice) ?> to:</h6>
                            <div class="payment-methods-grid">
                                <div class="pay-method evc">
                                    <span class="pay-method-name"><i class="fas fa-mobile-alt"></i> EVC Plus</span>
                                    <span class="pay-method-num"><?= sanitize(getSetting('evc_number')) ?></span>
                                </div>
                                <div class="pay-method zaad">
                                    <span class="pay-method-name"><i class="fas fa-mobile-alt"></i> Zaad</span>
                                    <span class="pay-method-num"><?= sanitize(getSetting('zaad_number')) ?></span>
                                </div>
                                <div class="pay-method sahal">
                                    <span class="pay-method-name"><i class="fas fa-mobile-alt"></i> Sahal</span>
                                    <span class="pay-method-num"><?= sanitize(getSetting('sahal_number')) ?></span>
                                </div>
                                <div class="pay-method edahab">
                                    <span class="pay-method-name"><i class="fas fa-mobile-alt"></i> eDahab</span>
                                    <span class="pay-method-num"><?= sanitize(getSetting('edahab_number')) ?></span>
                                </div>
                                <?php if (getSetting('bank_account')): ?>
                                <div class="pay-method bank pay-method-full">
                                    <span class="pay-method-name"><i class="fas fa-university"></i> Bank</span>
                                    <span class="pay-method-num"><?= sanitize(getSetting('bank_name')) ?> — <?= sanitize(getSetting('bank_account')) ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($showPaymentForm): ?>
                        <div class="payment-divider"></div>

                        <div class="payment-section">
                            <h6 class="payment-section-title">Submit payment details</h6>

                            <?php if ($error): ?>
                                <div class="payment-alert"><?= sanitize($error) ?></div>
                            <?php endif; ?>

                            <form method="POST" enctype="multipart/form-data" action="<?= BASE_URL ?>/payment.php?order=<?= (int) $existingOrder['id'] ?>" class="payment-form">
                                <?= csrfField() ?>
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <label class="form-label-custom">Payment Method *</label>
                                        <select name="payment_method" class="form-control form-control-dark form-control-sm" required>
                                            <option value="">Select method</option>
                                            <option value="evc_plus">EVC Plus</option>
                                            <option value="zaad">Zaad</option>
                                            <option value="sahal">Sahal</option>
                                            <option value="edahab">eDahab</option>
                                            <option value="bank_transfer">Bank Transfer</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label-custom">Transaction ID *</label>
                                        <input type="text" name="transaction_id" class="form-control form-control-dark form-control-sm" placeholder="Reference ID" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label-custom">Sender Phone *</label>
                                        <input type="text" name="sender_phone" class="form-control form-control-dark form-control-sm" placeholder="252612345678" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label-custom">Screenshot</label>
                                        <input type="file" name="screenshot" class="form-control form-control-dark form-control-sm" accept="image/*">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary-custom btn-sm w-100 payment-submit-btn">
                                    <i class="fas fa-paper-plane me-1"></i>Submit Payment
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
