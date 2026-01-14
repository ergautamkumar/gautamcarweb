<?php
session_start();
include 'db.php';
$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Store user ID or email in session, not password
        $_SESSION['user'] = $user['id']; 
        $_SESSION['user_firstname'] = $user['first_name']; // <-- ye important
        $success = true;
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background:#020617;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:15px;
        }
        .card {
            background:#0f172a;
            color:#fff;
            width:100%;
            max-width:400px;
            border-radius:12px;
        }
        .form-control {
            background:#020617;
            color:#fff;
            border:1px solid #334155;
        }
        .form-control::placeholder {
            color:#94a3b8;
        }
        .form-control:focus {
            background:#020617;
            color:#fff;
            border-color:#6366f1;
            box-shadow:none;
        }
        @media(max-width:768px){
            .card {
                min-height:auto;
            }
        }
        
    </style>
</head>
<body>

<div class="card p-4 shadow">
    <h3 class="text-center mb-3">Login</h3>
    <form method="POST">
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button name="login" class="btn btn-primary w-100">Login</button>
        <p class="text-center mt-3">
            Don't have an account? <a href="register.php" class="text-info">Register</a>
        </p>
    </form>
</div>

<!-- SweetAlert -->
<?php if (isset($success) && $success): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Login Successful',
    text: 'Welcome back!',
    confirmButtonColor: '#6366f1'
}).then(() => {
    window.location.href = 'dashboard.php';
});
</script>
<?php elseif ($error): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Login Failed',
    text: '<?php echo $error; ?>',
    confirmButtonColor: '#f87171'
});
</script>
<?php endif; ?>

</body>
</html>
