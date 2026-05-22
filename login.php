<?php
session_start();
require_once 'db.php';

$error = '';
$login_type = $_GET['type'] ?? 'customer'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $type     = $_POST['type']; 

    $stmt = $conn->prepare("SELECT id, first_name, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        
        if ($type === 'admin' && $user['role'] !== 'admin') {
            $error = "This account does not have admin access!";
        } 
        elseif ($type === 'customer' && $user['role'] === 'admin') {
            $error = "Please use Admin Login section.";
        } 
        else {
            if ($type === 'admin') {
                $_SESSION['admin_id']   = $user['id'];
                $_SESSION['admin_name'] = $user['first_name'];
                $_SESSION['role']       = 'admin';
                header("Location: admin/dashboard.php");
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name']    = $user['first_name'];
                $_SESSION['role']    = $user['role'];
                header("Location: index.php");
            }
            exit();
        }
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bloom Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-pink-50 via-purple-50 to-white min-h-screen">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3 text-2xl font-bold">
                <span class="text-4xl">🌸</span> Bloom Boutique
            </a>
        </div>
    </header>

    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-5xl overflow-hidden grid md:grid-cols-2">

            <!-- Left Side -->
            <div class="hidden md:flex bg-gradient-to-br from-pink-600 to-purple-600 text-white flex-col justify-center p-12">
                <div class="text-6xl mb-6">🌷</div>
                <h2 class="text-4xl font-bold leading-tight mb-4">Welcome Back</h2>
                <p class="text-pink-100">Fresh flowers, beautiful moments.</p>
            </div>

            <!-- Right Side - Login -->
            <div class="p-10 md:p-16">
                <div class="flex border-b mb-8">
                    <button onclick="switchTab('customer')" 
                            id="customer-tab"
                            class="flex-1 py-4 text-lg font-semibold border-b-4 transition <?= $login_type === 'customer' ? 'border-pink-600 text-pink-600' : 'border-transparent text-gray-500' ?>">
                        Customer Login
                    </button>
                    <button onclick="switchTab('admin')" 
                            id="admin-tab"
                            class="flex-1 py-4 text-lg font-semibold border-b-4 transition <?= $login_type === 'admin' ? 'border-pink-600 text-pink-600' : 'border-transparent text-gray-500' ?>">
                        Admin Login
                    </button>
                </div>

                <?php if($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-5 py-4 rounded-2xl mb-6 text-center">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- Customer Login -->
                <form id="customer-form" method="POST" class="<?= $login_type !== 'customer' ? 'hidden' : '' ?>">
                    <input type="hidden" name="type" value="customer">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" required class="w-full px-6 py-4 border rounded-2xl focus:border-pink-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-6 py-4 border rounded-2xl focus:border-pink-500">
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white py-5 rounded-2xl text-lg font-semibold">
                        Login as Customer
                    </button>
                </form>

                <!-- Admin Login -->
                <form id="admin-form" method="POST" class="<?= $login_type !== 'admin' ? 'hidden' : '' ?>">
                    <input type="hidden" name="type" value="admin">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Admin Email</label>
                        <input type="email" name="email" required class="w-full px-6 py-4 border rounded-2xl focus:border-pink-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Admin Password</label>
                        <input type="password" name="password" required class="w-full px-6 py-4 border rounded-2xl focus:border-pink-500">
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-700 to-violet-700 text-white py-5 rounded-2xl text-lg font-semibold">
                        Login as Administrator
                    </button>
                </form>

                
                <p id="register-link" class="text-center mt-8 text-gray-600 <?= $login_type === 'admin' ? 'hidden' : '' ?>">
                    Don't have an account? 
                    <a href="register.php" class="text-pink-600 font-semibold hover:underline">Register here</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            document.getElementById('customer-form').classList.add('hidden');
            document.getElementById('admin-form').classList.add('hidden');
            document.getElementById(tab + '-form').classList.remove('hidden');

            document.getElementById('customer-tab').classList.remove('border-pink-600', 'text-pink-600');
            document.getElementById('admin-tab').classList.remove('border-pink-600', 'text-pink-600');
            document.getElementById(tab + '-tab').classList.add('border-pink-600', 'text-pink-600');

            
            document.getElementById('register-link').classList.toggle('hidden', tab === 'admin');
        }
    </script>
</body>
</html>