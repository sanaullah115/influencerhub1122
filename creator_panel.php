<?php
session_start();

// 🔒 Security check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'creator'){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Creator Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: white;
        }

        .sidebar {
            height: 100vh;
            background: #111827;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 10px;
            margin-bottom: 10px;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #1f2937;
        }

        .card-custom {
            background: #1e293b;
            border: none;
            border-radius: 15px;
            color: white;
        }

        .topbar {
            background: #111827;
            padding: 15px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4>👤 Creator Panel</h4>
            <hr>

            <a href="#">🏠 Dashboard</a>
            <a href="#">💼 Available Deals</a>
            <a href="#">📨 My Applications</a>
            <a href="#">💰 Earnings</a>
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">

            <!-- Top Bar -->
            <div class="topbar mb-4">
                <h4>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h4>
                <p class="mb-0">Manage your deals and collaborations</p>
            </div>

            <!-- Stats Cards -->
            <div class="row">

                <div class="col-md-4">
                    <div class="card card-custom p-3">
                        <h5>📨 Applications</h5>
                        <h2>12</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-custom p-3">
                        <h5>💼 Active Deals</h5>
                        <h2>5</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-custom p-3">
                        <h5>💰 Earnings</h5>
                        <h2>Rs 25,000</h2>
                    </div>
                </div>

            </div>

            <!-- Deals Section -->
            <div class="card card-custom mt-4 p-3">
                <h5>🔥 Latest Available Deals</h5>
                <hr>

                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>Brand</th>
                            <th>Deal Title</th>
                            <th>Budget</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Tech Brand</td>
                            <td>YouTube Promotion</td>
                            <td>Rs 10,000</td>
                            <td><button class="btn btn-success btn-sm">Apply</button></td>
                        </tr>

                        <tr>
                            <td>Fashion Hub</td>
                            <td>Instagram Post</td>
                            <td>Rs 5,000</td>
                            <td><button class="btn btn-success btn-sm">Apply</button></td>
                        </tr>
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</div>

</body>
</html>