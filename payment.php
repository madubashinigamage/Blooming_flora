<?php
session_start();
require_once 'db.php';
require_once 'includes/header.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Calculate Total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center mb-10">
            <h1 class="text-5xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                Secure Checkout
            </h1>
            <p class="text-gray-600 mt-2">Complete your order - Bloom Boutique 🌸</p>
        </div>

        <form id="checkoutForm" action="process_order.php" method="POST" class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 p-10">
                
                <!-- Delivery Information -->
                <div>
                    <h2 class="text-2xl font-semibold mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-truck text-purple-600"></i> Delivery Information
                    </h2>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" class="w-full border border-gray-300 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-purple-500" 
                                   placeholder="071 234 5678" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Address <span class="text-red-500">*</span></label>
                            <textarea name="shipping_address" rows="4" class="w-full border border-gray-300 rounded-3xl px-6 py-4 focus:ring-2 focus:ring-purple-500 resize-y"
                                      placeholder="House No, Street, City, Postal Code" required></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Delivery Date</label>
                            <input type="date" name="estimated_delivery" class="w-full border border-gray-300 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-purple-500"
                                   min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Notes</label>
                            <textarea name="delivery_notes" rows="3" class="w-full border border-gray-300 rounded-3xl px-6 py-4 focus:ring-2 focus:ring-purple-500 resize-y"
                                      placeholder="Special instructions..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div>
                    <h2 class="text-2xl font-semibold mb-6">Payment Method</h2>

                    <div class="space-y-6">
                        <label class="payment-option flex gap-6 p-6 border-2 border-transparent rounded-3xl cursor-pointer hover:border-purple-200">
                            <input type="radio" name="payment_method" value="cod" checked class="mt-1 accent-purple-600">
                            <div class="flex-1">
                                <div class="flex items-center gap-4">
                                    <span class="text-4xl">💵</span>
                                    <div>
                                        <h3 class="font-bold text-xl">Cash on Delivery</h3>
                                        <p class="text-gray-600 text-sm">Pay when your order arrives</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label class="payment-option flex gap-6 p-6 border-2 border-transparent rounded-3xl cursor-pointer hover:border-purple-200">
                            <input type="radio" name="payment_method" value="card" class="mt-1 accent-purple-600">
                            <div class="flex-1">
                                <div class="flex items-center gap-4">
                                    <span class="text-4xl">💳</span>
                                    <div>
                                        <h3 class="font-bold text-xl">Credit / Debit Card</h3>
                                        <p class="text-gray-600 text-sm">Visa, Mastercard, Amex</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Card Form -->
                    <div id="card-form" class="hidden mt-8 pt-6 border-t">
                        <h3 class="font-semibold mb-5">Card Information</h3>
                        <div class="space-y-5">
                            <input type="text" name="card_name" class="w-full border rounded-2xl px-6 py-4" placeholder="Card Holder Name" required>
                            <input type="text" name="card_number" maxlength="19" class="w-full border rounded-2xl px-6 py-4" placeholder="1234 5678 9012 3456" required>
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" name="expiry" maxlength="5" class="border rounded-2xl px-6 py-4" placeholder="MM/YY" required>
                                <input type="password" name="pin" maxlength="4" class="border rounded-2xl px-6 py-4" placeholder="CVV / PIN" required>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mt-8 bg-gradient-to-br from-purple-600 to-pink-600 text-white rounded-3xl p-8">
                        <div class="flex justify-between text-2xl font-bold">
                            <span>Total Amount</span>
                            <span>LKR <?= number_format($total, 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-10 pt-0 border-t">
                <button type="submit" onclick="return confirmOrder()" 
                        class="w-full py-7 rounded-3xl text-2xl font-bold text-white bg-gradient-to-r from-pink-600 to-purple-600 hover:brightness-110 transition-all">
                    Confirm & Place Order
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Show/Hide Card Form
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('card-form').classList.toggle('hidden', this.value !== 'card');
    });
});

function confirmOrder() {
    const method = document.querySelector('input[name="payment_method"]:checked').value;
    if (method === 'card') {
        if (!document.querySelector('input[name="card_name"]').value.trim() || 
            !document.querySelector('input[name="card_number"]').value.trim()) {
            alert("Please fill all card details");
            return false;
        }
    }
    return confirm("Are you sure you want to place this order?");
}
</script>

<?php require_once 'includes/footer.php'; ?>