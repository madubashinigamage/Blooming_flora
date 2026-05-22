<?php 
$page_title = "Bloom Boutique - Fresh Flowers & Gifts";
require_once 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-pink-50 via-white to-purple-50">
    <div class="absolute inset-0 bg-[url('images/ui/download (61).jpg')] bg-cover bg-center opacity-10"></div>
    
    <div class="container mx-auto px-6 relative z-10 text-center max-w-4xl">
        <div class="inline-flex items-center gap-3 bg-white/90 backdrop-blur px-6 py-3 rounded-full mb-8 shadow-md">
            <span class="text-pink-500 text-xl">🌷</span>
            <span class="font-medium text-pink-700">20% OFF For New Members</span>
        </div>
        
        <h1 class="text-6xl md:text-7xl font-bold leading-tight text-gray-900 mb-6">
            HAPPY MOTHER’S DAY!
        </h1>
        <p class="text-2xl md:text-3xl text-gray-700 mb-10">
            Bouquets your mom will love
        </p>
        
        <a href="shop.php" 
           class="inline-block bg-gradient-to-r from-pink-600 to-purple-600 text-white px-12 py-5 rounded-full text-xl font-semibold hover:scale-105 transition shadow-xl">
            START SHOPPING
        </a>
    </div>

    <!-- Floating Decorative Images -->
    <img src="images/ui/download (61).jpg" 
         class="absolute top-32 right-12 w-64 rotate-12 shadow-2xl rounded-3xl hidden lg:block" alt="">
    <img src="images/ui/Happy Mother's Day Poster Photography Style Floral Gift Box With Ribbon Petals Falling Holiday Wishes PNG Images _ PNG Free Download - Pikbest.jpg" 
         class="absolute bottom-40 left-12 w-52 -rotate-12 shadow-2xl rounded-3xl hidden lg:block" alt="">
</section>

<!-- Trust Bar -->
<section class="py-10 bg-white border-b">
    <div class="container mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        <div class="flex flex-col items-center gap-3">
            <div class="text-5xl">🚚</div>
            <div>
                <p class="font-semibold">Free Delivery</p>
                <p class="text-sm text-gray-500">On orders over LKR 5000</p>
            </div>
        </div>
        <div class="flex flex-col items-center gap-3">
            <div class="text-5xl">📱</div>
            <div>
                <p class="font-semibold">Easy Online Order</p>
                <p class="text-sm text-gray-500">Secure & Simple</p>
            </div>
        </div>
        <div class="flex flex-col items-center gap-3">
            <div class="text-5xl">🌺</div>
            <div>
                <p class="font-semibold">Freshness Guaranteed</p>
                <p class="text-sm text-gray-500">7+ days fresh</p>
            </div>
        </div>
        <div class="flex flex-col items-center gap-3">
            <div class="text-5xl">🎨</div>
            <div>
                <p class="font-semibold">Handcrafted</p>
                <p class="text-sm text-gray-500">With love & care</p>
            </div>
        </div>
    </div>
</section>

<!-- Popular Bouquets -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-3">Popular Bouquets</h2>
        <p class="text-center text-gray-600 mb-12">Freshly picked & beautifully arranged</p>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="relative overflow-hidden rounded-3xl shadow-md">
                    <img src="images/ui/672514156899205049.jpg" 
                         class="w-full h-80 object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <h3 class="mt-5 font-semibold text-lg">Romantic Red Roses</h3>
                <p class="text-pink-600 font-medium">LKR 6,900</p>
            </div>

            <div class="text-center group">
                <div class="relative overflow-hidden rounded-3xl shadow-md">
                    <img src="images/ui/382383824635321755.jpg" 
                         class="w-full h-80 object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <h3 class="mt-5 font-semibold text-lg">Sunny Sunflowers</h3>
                <p class="text-pink-600 font-medium">LKR 4,200</p>
            </div>

            <div class="text-center group">
                <div class="relative overflow-hidden rounded-3xl shadow-md">
                    <img src="images/ui/384424518214067147.jpg" 
                         class="w-full h-80 object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <h3 class="mt-5 font-semibold text-lg">Pastel Dream</h3>
                <p class="text-pink-600 font-medium">LKR 5,500</p>
            </div>

            <div class="text-center group">
                <div class="relative overflow-hidden rounded-3xl shadow-md">
                    <img src="images/ui/download (60).jpg" 
                         class="w-full h-80 object-cover group-hover:scale-110 transition duration-500" alt="">
                </div>
                <h3 class="mt-5 font-semibold text-lg">Royal Orchid</h3>
                <p class="text-pink-600 font-medium">LKR 8,900</p>
            </div>
        </div>
    </div>
</section>

<!-- Flower Experts -->
<section class="py-20 bg-gradient-to-br from-pink-50 to-purple-50">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-4">Our Flower Experts</h2>
        <p class="text-center text-gray-600 mb-16">Passionate florists crafting beauty every day</p>

        <div class="grid md:grid-cols-4 gap-10">
            <div class="text-center">
                <img src="https://picsum.photos/id/64/300/300" class="w-44 h-44 mx-auto rounded-full object-cover shadow-xl border-4 border-white" alt="">
                <h3 class="mt-5 font-semibold">Malini Perera</h3>
                <p class="text-pink-600">Chief Florist</p>
            </div>
            <div class="text-center">
                <img src="https://picsum.photos/id/1005/300/300" class="w-44 h-44 mx-auto rounded-full object-cover shadow-xl border-4 border-white" alt="">
                <h3 class="mt-5 font-semibold">Rohan Wijesinghe</h3>
                <p class="text-pink-600">Senior Designer</p>
            </div>
            <div class="text-center">
                <img src="https://picsum.photos/id/201/300/300" class="w-44 h-44 mx-auto rounded-full object-cover shadow-xl border-4 border-white" alt="">
                <h3 class="mt-5 font-semibold">Nethmi Silva</h3>
                <p class="text-pink-600">Creative Florist</p>
            </div>
            <div class="text-center">
                <img src="https://picsum.photos/id/1009/300/300" class="w-44 h-44 mx-auto rounded-full object-cover shadow-xl border-4 border-white" alt="">
                <h3 class="mt-5 font-semibold">Kavindu Raj</h3>
                <p class="text-pink-600">Wedding Specialist</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>