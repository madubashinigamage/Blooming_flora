<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone      = trim($_POST['phone'] ?? '');
    $address    = trim($_POST['address'] ?? '');

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "All required fields must be filled!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "An account with this email already exists!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users 
                (first_name, last_name, email, password, phone, address) 
                VALUES (?, ?, ?, ?, ?, ?)");
            
            try {
                $stmt->execute([$first_name, $last_name, $email, $hashed_password, $phone, $address]);
                
                $success = "🎉 Registration successful! You can now <a href='login.php' class='text-pink-600 underline'>login here</a>";
                
                // Clear form after success
                $_POST = array();
                
            } catch(PDOException $e) {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bloom Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-pink-50 via-purple-50 to-white min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3 text-2xl font-bold">
                <span class="text-4xl">🌸</span> Bloom Boutique
            </a>
        </div>
    </header>

    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-pink-600 to-purple-600 p-10 text-white text-center">
                <div class="text-6xl mb-4">🌷</div>
                <h2 class="text-3xl font-bold">Create Your Account</h2>
                <p class="mt-3 opacity-90">Join Bloom Boutique family</p>
            </div>

            <div class="p-10">
                <?php if($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-5 py-3 rounded-2xl mb-6">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <?php if($success): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-4 rounded-2xl mb-6 text-center">
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    
                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                            <input type="text" name="first_name" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" 
                                   required class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                            <input type="text" name="last_name" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" 
                                   required class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               required class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" 
                               class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Address (Optional)</label>
                        <textarea name="address" rows="3" 
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required 
                               class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                        <input type="password" name="confirm_password" required 
                               class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-pink-500">
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white py-5 rounded-2xl text-lg font-semibold hover:brightness-110 transition">
                        Create Account
                    </button>
                </form>

                <p class="text-center mt-8 text-gray-600">
                    Already have an account? 
                    <a href="login.php" class="text-pink-600 font-semibold hover:underline">Login here</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>