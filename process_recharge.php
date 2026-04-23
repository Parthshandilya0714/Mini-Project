<?php
session_start();
include('db.php');

/** * AeroMart Financial Processing Node
 * Protocol: Atomic Balance Increment & Transaction Logging
 */

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    $amount = (float)$_POST['amount'];

    if ($amount > 0) {
        // 1. Database Transaction Start (Safety Protocol)
        $conn->begin_transaction();

        try {
            // STEP A: Update User's Wallet Balance
            $update_sql = "UPDATE users SET wallet_balance = wallet_balance + ? WHERE user_id = ?";
            $stmt1 = $conn->prepare($update_sql);
            $stmt1->bind_param("di", $amount, $u_id);
            $stmt1->execute();

            // STEP B: Log the Transaction for Admin Auditing
            // sender_id = 0 means System/Recharge Node
            $t_type = 'Recharge';
            $log_sql = "INSERT INTO transactions (sender_id, receiver_id, amount, t_type) VALUES (0, ?, ?, ?)";
            $stmt2 = $conn->prepare($log_sql);
            $stmt2->bind_param("ids", $u_id, $amount, $t_type);
            $stmt2->execute();

            // 2. Protocol Finalized: Commit changes to the node
            $conn->commit();

            // Success Redirect
            header("Location: wallet.php?status=success&topup=" . $amount);

        } catch (Exception $e) {
            // Rollback in case of system failure
            $conn->rollback();
            header("Location: wallet.php?status=failed");
        }

        $stmt1->close();
        $stmt2->close();
        $conn->close();
    }
} else {
    header("Location: wallet.php");
    exit();
}
?>