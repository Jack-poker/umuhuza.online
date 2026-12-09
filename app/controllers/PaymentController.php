<?php

class PaymentController {
    public function upgrade($pdo) {
        requireLogin();
        $user = currentUser();
        $dashRoute = (($user['account_type'] ?? '') === 'agent') ? '?route=agent-dashboard' : '?route=provider-dashboard';
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // 1. Verify CSRF token
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token invalid or expired. Please try submitting again.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            flash('error', 'Authentication required. Please log in again.');
            header('Location: ?route=login');
            exit;
        }

        // 2. Validate selected plan from database
        $planId = (int) ($_POST['plan_id'] ?? 0);
        if (!$pdo) {
            flash('error', 'Database service unavailable. Please try again later.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        $planStmt = $pdo->prepare('SELECT * FROM plans WHERE id = ? LIMIT 1');
        $planStmt->execute([$planId]);
        $plan = $planStmt->fetch(PDO::FETCH_ASSOC);

        if (!$plan || (int)$plan['id'] <= 1) {
            flash('error', 'Please select a valid paid upgrade plan (Premium or Super).');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // 3. Authoritative price from database
        $authoritativePrice = (float) ($plan['price'] ?? 0);
        if ($authoritativePrice <= 0) {
            flash('error', 'The selected plan cannot be purchased manually.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // Verify submitted amount if present
        $submittedAmount = isset($_POST['amount']) ? (float)$_POST['amount'] : $authoritativePrice;
        if ($submittedAmount > 0 && abs($submittedAmount - $authoritativePrice) > 0.01) {
            flash('error', 'Payment amount must match the official plan price of RWF ' . number_format($authoritativePrice) . '.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }
        $amount = $authoritativePrice;

        // 4. Sanitize and validate inputs
        $rawTransactionId = sanitize($_POST['transaction_id'] ?? '');
        $senderName       = sanitize($_POST['sender_name'] ?? '');
        $senderPhone      = sanitize($_POST['sender_phone'] ?? '');
        $method           = sanitize($_POST['method'] ?? 'mobile_money');

        // Remove whitespace from transaction ID for validation
        $transactionId = preg_replace('/\s+/', '', $rawTransactionId);

        if ($transactionId === '' || $senderName === '' || $senderPhone === '') {
            flash('error', 'Please provide the transaction reference ID, sender name, and sender phone number.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // 5. Validate transaction ID format:
        // - Mobile Money: 8 to 20 digits (e.g. MTN MoMo SMS transaction ID)
        // - Bank Transfer: 2 letters + 10 to 20 digits (e.g. BK20260610001234)
        // - Alphanumeric reference: 8 to 35 characters
        $isValidNumeric   = (bool) preg_match('/^\d{8,20}$/', $transactionId);
        $isValidBank      = (bool) preg_match('/^[A-Za-z]{2}\d{10,20}$/', $transactionId);
        $isValidAlphanum  = (bool) preg_match('/^[A-Za-z0-9.\-_]{8,35}$/', $transactionId);

        if (!$isValidNumeric && !$isValidBank && !$isValidAlphanum) {
            flash('error', 'Invalid transaction ID format. Please enter a valid Mobile Money transaction ID (e.g. 10 to 15 digits) or bank reference.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // 6. Check for duplicate transaction ID
        $dupStmt = $pdo->prepare('SELECT id FROM payments WHERE transaction_id = ? LIMIT 1');
        $dupStmt->execute([$transactionId]);
        if ($dupStmt->fetch()) {
            flash('error', 'This transaction ID has already been submitted. If you already paid, please await admin verification.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // 7. Check for existing pending payment for this user
        $pendingStmt = $pdo->prepare('SELECT id, transaction_id FROM payments WHERE user_id = ? AND status = "pending" LIMIT 1');
        $pendingStmt->execute([$userId]);
        $existingPending = $pendingStmt->fetch(PDO::FETCH_ASSOC);
        if ($existingPending) {
            flash('error', 'You already have a pending payment request (Ref: ' . e($existingPending['transaction_id']) . ') awaiting admin verification.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // 8. Insert into payments table
        try {
            $paymentCreated = Payment::create($pdo, [
                'user_id'        => $userId,
                'plan_id'        => (int) $plan['id'],
                'transaction_id' => $transactionId,
                'sender_name'    => $senderName,
                'sender_phone'   => $senderPhone,
                'amount'         => $amount,
                'method'         => $method ?: 'mobile_money',
            ]);

            if (!$paymentCreated) {
                flash('error', 'Failed to record your payment request. Please try again.');
                header("Location: {$dashRoute}&view=payments");
                exit;
            }
        } catch (\Exception $e) {
            error_log("Payment submission failed for user {$userId}: " . $e->getMessage());
            flash('error', 'A database error occurred while submitting payment. Please try again or contact support.');
            header("Location: {$dashRoute}&view=payments");
            exit;
        }

        // 9. Send notifications
        $formattedAmount = number_format($amount);
        $planName = $plan['name'];
        NotificationModel::create(
            $pdo,
            $userId,
            "Your manual payment request of RWF {$formattedAmount} for {$planName} Plan has been submitted for review. Ref: {$transactionId}"
        );
        NotificationModel::notifyAdmins(
            $pdo,
            "New payment submitted: RWF {$formattedAmount} for {$planName} Plan from {$senderName} ({$senderPhone}), Ref: {$transactionId}",
            null,
            '?route=admin-dashboard&view=finance&tab=fin-payments'
        );

        // 10. Flash clear success message and return to Payments tab
        flash('success', "Payment request for {$planName} Plan (RWF {$formattedAmount}) was submitted successfully! Our team will verify and activate your subscription shortly.");
        header("Location: {$dashRoute}&view=payments");
        exit;
    }
}
