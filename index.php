<!DOCTYPE html>
<html>
<head>
    <title>InfluencerHub - VIP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0f172a,#1e293b);
            color:white;
        }
        .hero{
            padding:100px 0;
        }
        .glass{
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius:20px;
            padding:20px;
        }
        .btn-vip{
            background: #6366f1;
            color:white;
            border-radius:12px;
            padding:10px 20px;
        }
        .btn-vip:hover{
            background:#4f46e5;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-5">
    <a class="navbar-brand fw-bold">🔥 InfluencerHub</a>
    <div>
        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
        <a href="api/register.php" class="btn btn-vip btn-sm">Get Started</a>
    </div>
</nav>

<div class="container hero text-center">

    <h1 class="fw-bold display-5">Creators × Brands Marketplace</h1>
    <p class="text-secondary mt-3">Join free, get deals, earn commission 💰</p>

    <div class="mt-4">
        <a href="register.html" class="btn btn-vip btn-lg">Start Free</a>
    </div>

    <div class="row mt-5 g-4">
        <div class="col-md-4">
            <div class="glass">
                <h5>🎯 Creators</h5>
                <p>Find paid brand deals easily</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass">
                <h5>🏢 Brands</h5>
                <p>Hire influencers instantly</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass">
                <h5>💰 Commission</h5>
                <p>Earn from every successful deal</p>
            </div>
        </div>
    </div>

</div>

</body>
</html>