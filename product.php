<?php
session_start();
require_once 'includes/header.php';
require_once 'db.php';


$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    echo "<div class='container mx-auto px-6 py-20 text-center'><h2 class='text-3xl'>Product not found!</h2></div>";
    require_once 'includes/footer.php';
    exit();
}


$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='container mx-auto px-6 py-20 text-center'><h2 class='text-3xl'>Product not found!</h2></div>";
    require_once 'includes/footer.php';
    exit();
}


$stmt2 = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? AND status = 'active' LIMIT 4");
$stmt2->execute([$product['category'], $product_id]);
$related = $stmt2->fetchAll();
?>

<div class="container mx-auto px-6 py-12">
    <div class="grid lg:grid-cols-2 gap-12">
        
        <!-- Product Image -->
        <div>
            <img src="<?= htmlspecialchars($product['image'] ?? 'https://picsum.photos/id/1015/800/800') ?>" 
                 class="w-full rounded-3xl shadow-2xl object-cover" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>

        <!-- Product Details -->
        <div>
            <h1 class="text-4xl font-bold leading-tight"><?= htmlspecialchars($product['name']) ?></h1>
            
            <div class="flex items-center gap-4 mt-4">
                <span class="text-3xl font-bold text-pink-600">
                    LKR <?= number_format($product['price'], 2) ?>
                </span>
                <?php if ($product['stock'] > 0): ?>
                    <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-medium">
                        In Stock (<?= $product['stock'] ?>)
                    </span>
                <?php else: ?>
                    <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-medium">
                        Out of Stock
                    </span>
                <?php endif; ?>
            </div>

            <div class="mt-8">
                <h3 class="font-semibold text-lg mb-3">Description</h3>
                <p class="text-slate-600 leading-relaxed">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>
            </div>

            <div class="mt-8">
                <h3 class="font-semibold text-lg mb-3">Category</h3>
                <span class="inline-block bg-pink-100 text-pink-700 px-5 py-2 rounded-full">
                    <?= htmlspecialchars($product['category']) ?>
                </span>
            </div>

            <!-- Add to Cart -->
            <div class="mt-10">
                <button onclick="addToCart(<?= $product['id'] ?>)" 
                        class="w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white py-5 rounded-2xl text-xl font-semibold hover:brightness-110 transition flex items-center justify-center gap-3">
                    <i class="fa-solid fa-cart-plus"></i>
                    Add to Cart
                </button>
            </div>

            <div class="mt-8 text-center text-sm text-slate-500">
                ✅ Free delivery in Colombo & suburbs<br>
                ✅ Same-day delivery available
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <div class="mt-20">
        <h2 class="text-3xl font-bold mb-8">You May Also Like</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach($related as $rel): ?>
            <a href="product.php?id=<?= $rel['id'] ?>" class="group">
                <div class="flower-card bg-white rounded-3xl overflow-hidden shadow hover:shadow-xl transition">
                    <img src="<?= htmlspecialchars($rel['image'] ?? 'https://picsum.photos/id/1015/600/400') ?>" 
                         class="w-full h-64 object-cover group-hover:scale-105 transition" alt="">
                    <div class="p-6">
                        <h3 class="font-semibold"><?= htmlspecialchars($rel['name']) ?></h3>
                        <p class="text-pink-600 font-bold mt-2">
                            LKR <?= number_format($rel['price'], 2) ?>
                        </p>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function addToCart(productId) {
    fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=add&product_id=' + productId
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>