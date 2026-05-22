<?php 
require_once 'includes/header.php'; 
require_once 'db.php';


$stmt = $conn->prepare("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC");
$stmt->execute();
$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="container mx-auto px-6 py-12">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent mb-4">
                Bloom Blog
            </h1>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">
                Fresh stories, flower care tips, wedding trends & floral inspiration
            </p>
        </div>

        <?php if (empty($blogs)): ?>
            <div class="text-center py-20">
                <div class="text-6xl mb-6">🌸</div>
                <h2 class="text-3xl font-semibold mb-4">No blog posts yet</h2>
                <p class="text-slate-600">We're busy arranging beautiful stories for you.</p>
            </div>
        <?php else: ?>
            
            <!-- Blog Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($blogs as $blog): ?>
                <div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group">
                    
                    <!-- Image -->
                    <div class="relative">
                        <img src="<?= htmlspecialchars($blog['image'] ?? 'https://picsum.photos/id/1015/800/500') ?>" 
                             class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500" 
                             alt="<?= htmlspecialchars($blog['title']) ?>">
                        <div class="absolute top-4 right-4">
                            <span class="bg-white/90 text-pink-600 text-xs font-semibold px-4 py-2 rounded-3xl">
                                <?= htmlspecialchars($blog['category'] ?? 'Inspiration') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-8">
                        <p class="text-sm text-slate-500 mb-3">
                            <?= date('d M Y', strtotime($blog['created_at'])) ?>
                        </p>
                        
                        <h2 class="text-2xl font-semibold leading-tight mb-4 line-clamp-2 group-hover:text-pink-600 transition">
                            <?= htmlspecialchars($blog['title']) ?>
                        </h2>
                        
                        <p class="text-slate-600 line-clamp-3 mb-6">
                            <?= strip_tags(substr($blog['content'], 0, 180)) ?>...
                        </p>
                        
                        <a href="blog-detail.php?id=<?= $blog['id'] ?>" 
                           class="inline-flex items-center gap-2 text-pink-600 font-semibold hover:gap-3 transition">
                            Read Full Story 
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <!-- Newsletter -->
        <div class="mt-20 bg-gradient-to-r from-pink-600 to-purple-600 rounded-3xl p-12 text-white text-center">
            <h2 class="text-3xl font-bold mb-4">Stay Inspired</h2>
            <p class="mb-8 max-w-md mx-auto">Get weekly floral tips and special offers straight to your inbox</p>
            
            <div class="max-w-md mx-auto flex gap-3">
                <input type="email" placeholder="Your email address" 
                       class="flex-1 px-6 py-4 rounded-2xl text-slate-800 focus:outline-none">
                <button class="bg-white text-pink-600 px-10 py-4 rounded-2xl font-semibold hover:bg-pink-50 transition">
                    Subscribe
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>