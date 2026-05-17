<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// 🔥 Role-based query
if ($role == 'admin') {
    $query = "SELECT d.*, u.name 
              FROM deals d 
              JOIN users u ON d.brand_id = u.id 
              ORDER BY d.created_at DESC";
} elseif ($role == 'brand') {
    $query = "SELECT d.*, u.name 
              FROM deals d 
              JOIN users u ON d.brand_id = u.id 
              WHERE d.brand_id = $user_id
              ORDER BY d.created_at DESC";
} else {
    $query = "SELECT d.*, u.name 
              FROM deals d 
              JOIN users u ON d.brand_id = u.id 
              ORDER BY d.created_at DESC";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Deals Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-50 min-h-screen">

<div class="flex">

    <!-- Sidebar -->
    <?php include("sidebar.php"); ?>

    <!-- Main Content -->
    <div class="ml-64 p-8 w-full">

        <!-- Header -->
        <div class="flex justify-between items-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800">💼 Deals</h1>

            <div class="text-right">
                <p class="text-lg font-semibold text-gray-600">
                    Welcome,
                    <span class="text-green-600 font-bold">
                        <?php echo strtoupper($role); ?>
                    </span>
                </p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">

            <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-handshake text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800">25</p>
                        <p class="text-gray-500">Total Deals</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-check text-green-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800">12</p>
                        <p class="text-gray-500">Approved</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-times text-red-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800">5</p>
                        <p class="text-gray-500">Rejected</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Table Section -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <!-- Header -->
            <div class="p-8 border-b flex justify-between items-center">
                <h3 class="text-2xl font-bold text-gray-800">Recent Deals</h3>

                <input type="text"
                       placeholder="Search..."
                       class="border px-4 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50">
                        <tr class="text-left text-gray-600">
                            <th class="p-4">Title</th>
                            <th class="p-4">Brand</th>
                            <th class="p-4 text-right">Budget</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while($deal = mysqli_fetch_assoc($result)): ?>

                        <tr class="border-t hover:bg-gray-50 transition">

                            <td class="p-4 font-semibold text-gray-800">
                                <?php echo $deal['title']; ?>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?php echo $deal['name']; ?>
                            </td>

                            <td class="p-4 text-right font-bold text-green-600">
                                <?php echo $deal['budget']; ?> PKR
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs
                                    <?php
                                        if($deal['status']=='approved') echo 'bg-green-100 text-green-700';
                                        elseif($deal['status']=='rejected') echo 'bg-red-100 text-red-700';
                                        else echo 'bg-yellow-100 text-yellow-700';
                                    ?>">
                                    <?php echo $deal['status']; ?>
                                </span>
                            </td>

                            <td class="p-4 text-gray-500">
                                <?php echo $deal['created_at']; ?>
                            </td>

                        </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>

</body>
</html>