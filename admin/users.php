<?php
session_start();
include("../config/database.php");

// 🔒 Admin check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {

    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] == 'creator') {
            header("Location: creator_panel.php");
        } elseif ($_SESSION['role'] == 'brand') {
            header("Location: brand_panel.php");
        } else {
            header("Location: index.php");
        }
    } else {
        header("Location: index.php");
    }
    exit;
}

// DELETE USER (admin safe)
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $check = mysqli_query($conn, "SELECT role FROM users WHERE id = $id");
    $user = mysqli_fetch_assoc($check);

    if ($user && $user['role'] != 'admin') {
        mysqli_query($conn, "DELETE FROM creator_profiles WHERE user_id = $id");
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    }

    header("Location: users.php");
    exit;
}

// FETCH USERS
$query = "
SELECT u.*, cp.niche, cp.followers, cp.price
FROM users u
LEFT JOIN creator_profiles cp ON u.id = cp.user_id
ORDER BY u.created_at DESC
";

$result = mysqli_query($conn, $query);
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- 🔥 FIXED SIDEBAR -->
        <?php include("sidebar.php"); ?>

    <!-- MAIN CONTENT -->
    <div class="ml-64 w-full p-8">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">👥 Users Management</h1>
            <span class="bg-blue-600 text-white px-4 py-2 rounded-xl shadow">
                Total: <?php echo count($users); ?>
            </span>
        </div>

        <!-- TABLE CARD -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-700">All Users</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-4 text-left">Name</th>
                            <th class="p-4 text-left">Email</th>
                            <th class="p-4 text-left">Role</th>
                            <th class="p-4 text-left">Niche</th>
                            <th class="p-4 text-left">Followers</th>
                            <th class="p-4 text-left">Price</th>
                            <th class="p-4 text-left">Date</th>
                            <th class="p-4 text-left">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr class="border-t hover:bg-gray-50 transition">

                            <td class="p-4 font-semibold text-gray-800">
                                <?php echo htmlspecialchars($user['name']); ?>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-sm rounded-full font-semibold
                                <?php
                                if ($user['role'] == 'creator') echo 'bg-blue-100 text-blue-700';
                                elseif ($user['role'] == 'brand') echo 'bg-green-100 text-green-700';
                                else echo 'bg-purple-100 text-purple-700';
                                ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?php echo $user['niche'] ?? '-'; ?>
                            </td>

                            <td class="p-4 text-gray-600">
                                <?php echo $user['followers'] ?? '-'; ?>
                            </td>

                            <td class="p-4 font-semibold text-green-600">
                                <?php echo $user['price'] ? $user['price'] . " PKR" : '-'; ?>
                            </td>

                            <td class="p-4 text-gray-500">
                                <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                            </td>

                            <td class="p-4">
                                <?php if ($user['role'] != 'admin'): ?>
                                    <a href="?delete=<?php echo $user['id']; ?>"
                                       onclick="return confirm('Delete this user?')"
                                       class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm">
                                        Delete
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm">Protected</span>
                                <?php endif; ?>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        </div>

    </div>
</div>

</body>
</html>