<?php 
require_once 'includes/header.php'; 


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $success = "Thank you! Your message has been received. We'll get back to you soon. 🌸";
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<div class="container mx-auto px-6 py-16">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold section-title mb-4">Get in Touch</h1>
            <p class="text-xl text-slate-600">We'd love to hear from you. Reach out to us anytime.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-16">
            
            <!-- Contact Form -->
            <div class="bg-white rounded-3xl shadow-xl p-10">
                <h2 class="text-2xl font-semibold mb-8">Send Us a Message</h2>
                
                <?php if (isset($success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-5 rounded-2xl mb-8">
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-5 rounded-2xl mb-8">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Full Name *</label>
                            <input type="text" name="name" required
                                   class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Phone Number</label>
                            <input type="tel" name="phone"
                                   class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-sm font-medium mb-2">Email Address *</label>
                        <input type="email" name="email" required
                               class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                    </div>

                    <div class="mt-6">
                        <label class="block text-sm font-medium mb-2">Subject</label>
                        <input type="text" name="subject" 
                               class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                    </div>

                    <div class="mt-6">
                        <label class="block text-sm font-medium mb-2">Your Message *</label>
                        <textarea name="message" rows="6" required
                                  class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500"></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full mt-8 bg-gradient-to-r from-pink-600 to-purple-600 text-white py-5 rounded-2xl text-lg font-semibold hover:brightness-110 transition">
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="space-y-10">
                <div>
                    <h2 class="text-2xl font-semibold mb-8">Contact Information</h2>
                    
                    <div class="space-y-8">
                        <div class="flex gap-5">
                            <div class="text-4xl">📍</div>
                            <div>
                                <h3 class="font-semibold">Our Location</h3>
                                <p class="text-slate-600">No. 45, Flower Lane,<br>Colombo 05, Sri Lanka</p>
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="text-4xl">📞</div>
                            <div>
                                <h3 class="font-semibold">Phone</h3>
                                <p class="text-slate-600">+94 77 552 9915<br>+94 11 234 5678</p>
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="text-4xl">✉️</div>
                            <div>
                                <h3 class="font-semibold">Email</h3>
                                <p class="text-slate-600">info@bloomboutique.lk<br>orders@bloomboutique.lk</p>
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="text-4xl">🕒</div>
                            <div>
                                <h3 class="font-semibold">Business Hours</h3>
                                <p class="text-slate-600">
                                    Monday - Saturday: 8:00 AM - 7:00 PM<br>
                                    Sunday: 9:00 AM - 5:00 PM
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="bg-slate-100 h-80 rounded-3xl overflow-hidden">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.456789012345!2d79.860000!3d6.927000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNTUnMzcuMiJOIDc5wrA1MSc0OC4wIkU!5e0!3m2!1sen!2slk!4v1234567890" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>