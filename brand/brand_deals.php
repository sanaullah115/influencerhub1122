<?php
session_start();
include("../config/database.php");

if ($_SESSION['role'] != 'brand') {
    header("Location: index.php");
    exit;
}

$brand_id = $_SESSION['user_id'];

$query = "SELECT * FROM deals WHERE brand_id = $brand_id ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Deals</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <div class="w-64 fixed h-full bg-gray-900 text-white">
        <?php include("sidebar.php"); ?>
    </div>

    <div class="ml-64 w-full p-8">

        <h1 class="text-3xl font-bold mb-6">📦 My Deals</h1>

        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4 text-left">Title</th>
                        <th class="p-4 text-left">Budget</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="border-t hover:bg-gray-50">

                        <td class="p-4 font-semibold">
                            <?php echo $row['title']; ?>
                        </td>

                        <td class="p-4 text-green-600 font-bold">
                            <?php echo $row['budget']; ?> PKR
                        </td>

                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-700">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>

                        <td class="p-4 text-gray-500">
                            <?php echo $row['created_at']; ?>
                        </td>

                    </tr>
                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>