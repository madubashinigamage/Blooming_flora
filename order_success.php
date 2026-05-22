<?php
session_start();
require_once 'includes/header.php';
require_once 'db.php';


if (!isset($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit();
}
?>

<div class="min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-violet-50 flex items-center justify-center py-12">
    <div class="max-w-lg w-full bg-white rounded-3xl shadow-2xl overflow-hidden">
        
        <!-- Success Header -->
        <div class="bg-gradient-to-r from-pink-600 to-purple-600 text-white text-center py-12">
            <div class="text-7xl mb-4">🎉</div>
            <h1 class="text-4xl font-bold">Order Placed Successfully!</h1>
            <p class="mt-3 text-xl opacity-90">Thank you for shopping with Bloom Boutique 🌸</p>
        </div>

        <div class="p-10">
            <div class="text-center mb-10">
                <p class="text-slate-600">Order Number</p>
                <p class="text-4xl font-bold text-slate-800 mt-1">#<?= htmlspecialchars($_SESSION['last_order_id']) ?></p>
            </div>

            <div class="bg-slate-50 rounded-2xl p-6 mb-8">
                <div class="flex justify-between py-3">
                    <span class="text-slate-600">Payment Method</span>
                    <span class="font-semibold"><?= strtoupper(htmlspecialchars($_SESSION['last_payment_method'] ?? 'COD')) ?></span>
                </div>
                <div class="flex justify-between py-3 border-t">
                    <span class="text-slate-600">Total Amount</span>
                    <span class="font-bold text-xl">LKR <?= number_format($_SESSION['last_order_total'] ?? 0, 2) ?></span>
                </div>
            </div>

            <?php if (($_SESSION['last_payment_method'] ?? '') === 'cod'): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 p-6 rounded-2xl text-center mb-8">
                    <strong>Please prepare LKR <?= number_format($_SESSION['last_order_total'] ?? 0, 2) ?> cash</strong><br>
                    when our delivery partner arrives.
                </div>
            <?php endif; ?>

            <div class="text-center space-y-4">
                <a href="index.php" 
                   class="block w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white py-6 rounded-3xl text-xl font-bold hover:brightness-110 transition">
                    Back to Home
                </a>
                
                <a href="shop.php" 
                   class="block text-pink-600 hover:underline">
                    Continue Shopping →
                </a>
            </div>
        </div>
    </div>
</div>

<?php 
// Clear session data after showing success
unset($_SESSION['last_order_id'], 
      $_SESSION['last_order_total'], 
      $_SESSION['last_payment_method'],
      $_SESSION['success_message']);
?>

<?php require_once 'includes/footer.php'; ?>