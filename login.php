<?php
session_start();
include("config/database.php");
// 🔴 Already logged in
if (isset($_SESSION['user_id'])) {
    redirectUser($_SESSION['role']);
}

$error = "";

// 🔵 LOGIN CHECK
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ Prepared Statement (Security)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            // ✅ Session Set
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // 🔥 Redirect
            redirectUser($user['role']);

        } else {
            $error = "❌ Wrong Password";
        }

    } else {
        $error = "❌ User not found";
    }
}

// 🔥 Function for Role Redirect
function redirectUser($role)
{
    if ($role == 'admin') {
        header("Location: admin/dashboard.php"); // ✅ FIX
    } elseif ($role == 'creator') {
        header("Location: creator_panel.php");
    } elseif ($role == 'brand') {
        header("Location: brand_panel.php");
    } else {
        header("Location: ../user_panel.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Login - InfluencerHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center">
    <div class="bg-white p-12 rounded-3xl shadow-2xl max-w-md w-full">
        <h1 class="text-4xl font-bold text-center mb-8 text-gray-800">Admin Login</h1>
        <form method="POST">
            <input type="email" name="email" placeholder="admin@influencerhub.com"
                class="w-full p-4 border rounded-xl mb-4" required>
            <input type="password" name="password" placeholder="password" class="w-full p-4 border rounded-xl mb-6"
                required>
            <button type="submit" name="login"
                class="w-full bg-purple-600 text-white py-4 rounded-xl font-bold text-xl">
                Login
            </button>
        </form>
    </div>
</body>

</html>