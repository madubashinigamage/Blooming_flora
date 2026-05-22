<?php
session_start();           
require_once 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
   
    if ($_POST['action'] === 'add') {
        $product_id = (int)$_POST['product_id'];
        
        $stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE id = ? AND status = 'active'");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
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
            echo "✅ Added to cart successfully!";
        } else {
            echo "❌ Product not found!";
        }
        exit();
    }
}

// Now include header
require_once 'includes/header.php';
?>

<!-- Main Shop Page -->
<div class="container mx-auto px-6 py-12">
    <h1 class="text-5xl font-bold mb-4">Our Collection</h1>
    <p class="text-slate-600 mb-10">Fresh flowers handpicked daily</p>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" id="shop-products">
        <?php
        $stmt = $conn->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC");
        while($p = $stmt->fetch()): ?>
            <div class="flower-card bg-white rounded-3xl overflow-hidden shadow hover:shadow-xl transition">
                <div class="relative">
                    <img src="<?= htmlspecialchars($p['image'] ?? 'https://picsum.photos/id/1015/600/400') ?>"
                         class="w-full h-64 object-cover" alt="<?= htmlspecialchars($p['name']) ?>">
                </div>
                <div class="p-6">
                    <h3 class="font-semibold text-xl"><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="text-slate-500 text-sm mt-1 line-clamp-2"><?= htmlspecialchars($p['description'] ?? '') ?></p>
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-2xl font-bold">LKR <?= number_format($p['price'], 2) ?></span>
                        <button onclick="addToCart(<?= $p['id'] ?>)" 
                                class="bg-gradient-to-r from-pink-500 to-purple-500 text-white px-6 py-3 rounded-2xl hover:scale-105 transition text-sm">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
// Add to Cart Function
function addToCart(productId) {
    fetch('shop.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=add&product_id=' + productId
    })
    .then(response => response.text())
    .then(message => {
        alert(message.trim());
        updateCartCount();
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Something went wrong! Please try again.");
    });
}

function updateCartCount() {
    const countEl = document.getElementById('cart-count');
    if (countEl) {
        let current = parseInt(countEl.textContent) || 0;
        countEl.textContent = current + 1;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>