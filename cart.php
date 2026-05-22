<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $product_id = (int)$_POST['product_id'];
        
        $stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE id = ? AND status = 'active'");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $product_id) {
                    $item['quantity']++;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $_SESSION['cart'][] = [
                    'id'       => $product['id'],
                    'name'     => $product['name'],
                    'price'    => $product['price'],
                    'image'    => $product['image'],
                    'quantity' => 1
                ];
            }
            echo "✅ Product added to cart!";
        } else {
            echo "❌ Product not found!";
        }
        exit();
    }

    elseif ($action === 'update') {
        $product_id = (int)$_POST['product_id'];
        $new_quantity = max(1, (int)$_POST['quantity']);

        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity'] = $new_quantity;
                break;
            }
        }
        echo "updated";
        exit();
    }

    elseif ($action === 'remove') {
        $product_id = (int)$_POST['product_id'];
        
        $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], function($item) use ($product_id) {
            return $item['id'] != $product_id;
        }));

        echo "removed";
        exit();
    }
}

// ==================== INCLUDE HEADER ====================
require_once 'includes/header.php';

// ==================== CALCULATE TOTAL ====================
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<div class="container mx-auto px-6 py-12">
    <h1 class="text-4xl font-bold mb-8">Your Shopping Cart</h1>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="text-center py-20">
            <div class="text-6xl mb-6">🛒</div>
            <h2 class="text-2xl font-semibold mb-4">Your cart is empty</h2>
            <a href="shop.php" class="inline-block bg-gradient-to-r from-pink-600 to-purple-600 text-white px-8 py-4 rounded-full font-semibold hover:brightness-110 transition">
                Browse Flowers
            </a>
        </div>
    <?php else: ?>
        <div class="grid lg:grid-cols-3 gap-10">
            
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl shadow overflow-hidden">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="flex gap-6 p-6 border-b last:border-0" id="cart-item-<?= $item['id'] ?>">
                        <img src="<?= htmlspecialchars($item['image'] ?? 'https://picsum.photos/id/1015/600/400') ?>" 
                             class="w-24 h-24 object-cover rounded-2xl" alt="">
                        
                        <div class="flex-1">
                            <h3 class="font-semibold text-lg"><?= htmlspecialchars($item['name']) ?></h3>
                            <p class="text-pink-600 font-bold mt-1">LKR <?= number_format($item['price'], 2) ?></p>
                            
                            <div class="flex items-center gap-4 mt-4">
                                <div class="flex items-center border rounded-2xl">
                                    <button onclick="updateQuantity(<?= $item['id'] ?>, <?= $item['quantity'] - 1 ?>)" 
                                            class="px-4 py-2 text-xl font-bold hover:bg-gray-100">-</button>
                                    <span class="px-6 font-semibold"><?= $item['quantity'] ?></span>
                                    <button onclick="updateQuantity(<?= $item['id'] ?>, <?= $item['quantity'] + 1 ?>)" 
                                            class="px-4 py-2 text-xl font-bold hover:bg-gray-100">+</button>
                                </div>
                                
                                <button onclick="removeFromCart(<?= $item['id'] ?>)" 
                                        class="text-red-500 hover:text-red-700 transition flex items-center gap-1">
                                    <i class="fa-solid fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-right font-bold text-lg self-center">
                            LKR <?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Summary -->
            <div>
                <div class="bg-white rounded-3xl shadow p-8 sticky top-24">
                    <h3 class="text-xl font-semibold mb-6">Order Summary</h3>
                    <div class="flex justify-between mb-4">
                        <span class="text-slate-600">Subtotal</span>
                        <span class="font-semibold">LKR <?= number_format($total, 2) ?></span>
                    </div>
                    <div class="flex justify-between mb-4">
                        <span class="text-slate-600">Delivery</span>
                        <span class="text-green-600">Free</span>
                    </div>
                    <hr class="my-6">
                    <div class="flex justify-between text-xl font-bold">
                        <span>Total</span>
                        <span>LKR <?= number_format($total, 2) ?></span>
                    </div>

                    <a href="payment.php" 
                       class="block text-center bg-gradient-to-r from-pink-600 to-purple-600 text-white py-4 rounded-2xl font-semibold mt-8 hover:brightness-110 transition">
                        Proceed to Payment
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Update Quantity
function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) return;

    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=update&product_id=${productId}&quantity=${newQuantity}`
    })
    .then(() => location.reload());
}

// Remove Item
function removeFromCart(productId) {
    if (confirm("Are you sure you want to remove this item?")) {
        fetch('cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=remove&product_id=${productId}`
        })
        .then(() => location.reload())
        .catch(() => alert("Error removing item"));
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>