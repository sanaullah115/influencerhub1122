<?php
session_start();

// 🔒 Security check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'brand') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Brand Dashboard</title>

    <!-- Bootstrap -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-50 min-h-screen">


    <div class="flex">
        <div class="w-64 bg-white shadow-xl h-screen p-6 fixed">
            <h4 class="text-2xl font-bold mb-8">🏢 Brand Panel</h4>
            <hr>
            <nav class="space-y-4">
                <a href="dashboard.php" class="block p-3 rounded-xl bg-purple-100 text-purple-800 font-semibold">🏠
                    Dashboard</a>
                <a href="users.php" class="block p-3 rounded-xl hover:bg-gray-100">➕ Post New Deal</a>
                <a href="deals.php" class="block p-3 rounded-xl hover:bg-gray-100">📨 Applications</a>
                <a href="deals.php" class="block p-3 rounded-xl hover:bg-gray-100">🤝 Active Collaborations</a>
                <a href="deals.php" class="block p-3 rounded-xl hover:bg-gray-100">💰 Payments</a>
                <a href="logout.php" class="block p-3 rounded-xl hover:bg-red-100 text-red-600 mt-8">🚪 Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="ml-64 p-8">
            <div class="flex justify-between items-center mb-12">
                <!-- Top Bar -->
                <div class="topbar mb-4">
                    Welcome, <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Brand'; ?>
                     🏢 <p class="mb-0">Manage your influencer campaigns</p>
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
                            <!-- <p class="text-3xl font-bold text-gray-800"><?php echo $totalUsers; ?></p> -->
                            <p class="text-gray-600">
                            <h5>➕ Total Deals</h5>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-handshake text-2xl text-green-600"></i>
                        </div>
                        <div>
                            <!-- <p class="text-3xl font-bold text-gray-800"><?php echo $totalDeals; ?></p> -->
                            <p class="text-gray-600">🤝 Active Collaborations</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-xl hover:shadow-2xl transition">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-clock text-2xl text-yellow-600"></i>
                        </div>
                        <div>
                            <!-- <p class="text-3xl font-bold text-gray-800"><?php echo $pendingApps; ?></p> -->
                            <p class="text-gray-600">💰 Total Spent</p>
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
                                <!-- <?php echo number_format($totalRevenue * 0.1); ?> PKR</p> -->
                            <p class="text-gray-600">➕ Post New Deal</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🔥 POST DEAL FORM -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="text-xl font-semibold mb-4">➕ Post New Deal</h3>

                <form method="POST" class="space-y-4">

                    <div>
                        <label class="block mb-1">Deal Title</label>

                        <input type="text" name="title" placeholder="" class="w-full p-4 border rounded-xl mb-4"
                            required>
                    </div>

                    <div>
                        <label class="block mb-1">Budget</label>
                        <input type="text" name="budget" placeholder="" class="w-full p-4 border rounded-xl mb-4"
                            required>
                    </div>

                    <div>
                        <label class="block mb-1">Description</label>
                        <textarea name="description" rows="3" class="w-full p-4 border rounded-xl mb-4" required>

                </textarea>
                    </div>

                    <button type="submit" name="post_deal" class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded">
                        Post Deal
                    </button>

                </form>
            </div>

            <!-- Recent Deals Table -->
            <div class="bg-white mt-6 p-6 rounded-2xl shadow-lg">

    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold">📊 My Deals</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">

            <!-- Header -->
            <thead>
                <tr class="bg-white text-black-300 text-sm uppercase">
                    <th class="p-3">#</th>
                    <th class="p-3">Title</th>
                    <th class="p-3">Budget</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Date</th>
                    <th class="p-3 text-center">Action</th>
                </tr>
            </thead>

            <!-- Body -->
            <tbody class="text-gray-200 text-sm">

            <!-- <?php
            $brand_id = $_SESSION['user_id'];
            $i = 1;

            $query = "SELECT * FROM deals WHERE brand_id = $brand_id ORDER BY created_at DESC";
            $result = mysqli_query($conn, $query);

            while($deal = mysqli_fetch_assoc($result)){
                
                // Status color
                $statusColor = "bg-yellow-500"; // default
                if($deal['status'] == 'approved') $statusColor = "bg-green-500";
                if($deal['status'] == 'rejected') $statusColor = "bg-red-500";

                echo "
                <tr class='border-b border-white hover:bg-gray-700 transition'>
                    <td class='p-3'>$i</td>
                    <td class='p-3 font-semibold'>{$deal['title']}</td>
                    <td class='p-3'>Rs {$deal['budget']}</td>
                    <td class='p-3'>
                        <span class='$statusColor px-3 py-1 rounded-full text-xs'>
                            {$deal['status']}
                        </span>
                    </td>
                    <td class='p-3'>{$deal['created_at']}</td>
                    <td class='p-3 text-center space-x-2'>
                        <a href='edit_deal.php?id={$deal['id']}' 
                           class='bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded text-xs'>
                           Edit
                        </a>

                        <a href='delete_deal.php?id={$deal['id']}' 
                           onclick=\"return confirm('Delete this deal?')\"
                           class='bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-xs'>
                           Delete
                        </a>
                    </td>
                </tr>
                ";

                $i++;
            }
            ?> -->

            </tbody>
        </table>
    </div>
</div>




        </div>
    </div>

</body>

</html>