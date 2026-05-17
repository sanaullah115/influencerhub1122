<div class="w-64 bg-white shadow-xl h-screen p-6 fixed">
    <?php
    $role = $_SESSION['role'] ?? 'user';

    function panelTitle($role)
    {
        if ($role == 'admin')
            return 'Admin Panel';
        if ($role == 'brand')
            return 'Brand Panel';
        if ($role == 'creator')
            return 'Creator Panel';
        return 'Dashboard';
    }
    ?>

    <div class="p-6 text-black">

        <!-- 🔥 DYNAMIC TITLE -->
        <h2 class="text-2xl font-bold mb-8">
            <?php echo panelTitle($role); ?>
        </h2>
        <nav class="space-y-4">
            <a href="dashboard.php" class="block p-3 rounded-xl bg-purple-100 text-purple-800 font-semibold">📊
                Dashboard</a>
            <a href="users.php" class="block p-3 rounded-xl hover:bg-gray-100">👥 Users</a>
            <a href="deals.php" class="block p-3 rounded-xl hover:bg-gray-100">💰 Deals</a>
            <a href="../logout.php" class="block p-3 rounded-xl hover:bg-red-100 text-red-600 mt-8">🚪 Logout</a>
        </nav>
    </div>
    </div>