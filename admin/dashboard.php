<?php
// admin/dashboard.php
session_start();
include("../config/database.php");

// 🔴 Security check
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// =====================
// 📊 STATS (MYSQLI)
// =====================

// Total Users
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$totalUsers = mysqli_fetch_assoc($result)['total'];

// Total Deals
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM deals");
$totalDeals = mysqli_fetch_assoc($result)['total'];

// Total Revenue
$result = mysqli_query($conn, "SELECT SUM(commission) as total FROM deals");
$totalRevenue = mysqli_fetch_assoc($result)['total'];
if (!$totalRevenue)
    $totalRevenue = 0;

// Pending Applications
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM applications WHERE status='pending'");
$pendingApps = mysqli_fetch_assoc($result)['total'];

?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Sidebar -->
    <div class="flex">
        <?php include("sidebar.php"); ?>

        <!-- Main Content -->
        <div class="ml-64 p-8">
            <div class="flex justify-between items-center mb-12">
                <h1 class="text-4xl font-bold text-gray-800">Dashboard</h1>
                <div class="text-right">
                    <p class="text-2xl font-bold text-green-600">Total Revenue:
                        <?php echo number_format($totalRevenue); ?> PKR</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-users text-2xl text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $totalUsers; ?></p>
                            <p class="text-gray-600">Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-handshake text-2xl text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $totalDeals; ?></p>
                            <p class="text-gray-600">Total Deals</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-clock text-2xl text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-800"><?php echo $pendingApps; ?></p>
                            <p class="text-gray-600">Pending Apps</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-rupee-sign text-2xl text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-800">
                                <?php echo number_format($totalRevenue * 0.1); ?> PKR</p>
                            <p class="text-gray-600">Your Commission</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Deals Table -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="p-8 border-b">
                    <h3 class="text-2xl font-bold">Recent Deals</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="p-4 text-left">Title</th>
                                <th class="p-4 text-left">Brand</th>
                                <th class="p-4 text-right">Budget</th>
                                <th class="p-4 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT d.*, u.name 
                          FROM deals d 
                          JOIN users u ON d.brand_id = u.id 
                          ORDER BY d.created_at DESC 
                          LIMIT 10";

                            $result = mysqli_query($conn, $query);

                            while ($deal = mysqli_fetch_assoc($result)) {
                                echo "<tr class='border-t hover:bg-gray-50'>";
                                echo "<td class='p-4 font-semibold'>{$deal['title']}</td>";
                                echo "<td class='p-4'>{$deal['name']}</td>";
                                echo "<td class='p-4 text-right font-bold text-green-600'>{$deal['budget']} PKR</td>";
                                echo "<td class='p-4'><span class='px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm'>{$deal['status']}</span></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>