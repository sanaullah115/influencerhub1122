<?php
session_start();
include("../config/database.php");

// =======================
// FORM SUBMIT HANDLER
// =======================
if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if(empty($name) || empty($email) || empty($password) || empty($role)){
        $error = "All fields are required!";
    } else {

        // check email
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if($res->num_rows > 0){
            $error = "Email already exists!";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss", $name, $email, $hash, $role);

            if($stmt->execute()){

                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['name'] = $name;
                $_SESSION['role'] = $role;

                header("Location: ../api/login.php");
                exit();

            } else {
                $error = "Registration Failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - InfluencerHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
}

.card{
    background: rgba(255,255,255,0.06);
    border:none;
    border-radius:20px;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

input, select{
    background:#1e293b !important;
    border:none !important;
    color:white !important;
    margin-bottom:12px;
    padding:10px !important;
    border-radius:10px !important;
}

.btn-vip{
    background:#6366f1;
    border:none;
    padding:10px;
    border-radius:10px;
    width:100%;
}

.btn-vip:hover{
    background:#4f46e5;
}
</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 w-50">

<h3 class="text-center mb-3">🚀 Create Account</h3>

<?php if(isset($error)){ ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="name" class="form-control" placeholder="Full Name">

<input type="email" name="email" class="form-control" placeholder="Email">

<input type="password" name="password" class="form-control" placeholder="Password">

<select name="role" class="form-control">
    <option value="">Select Role</option>
    <option value="creator">Creator</option>
    <option value="brand">Brand</option>
</select>

<button type="submit" name="register" class="btn btn-vip">Register</button>

</form>

<p class="text-center mt-3">
Already have account? <a href="../login.php" class="text-info">Login</a>
</p>

</div>

</div>

</body>
</html>