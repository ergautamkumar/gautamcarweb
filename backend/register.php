<?php
include 'db.php';

$success = false;
$error = '';

if (isset($_POST['register'])) {
    $firstname = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastName']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This email is already registered!";
    } else {
        $sql = "INSERT INTO users (first_name, last_name, email, password) 
                VALUES ('$firstname', '$lastname', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            $success = true;
        } else {
            $error = "Something went wrong. Please try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #020617;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }
        .card {
            background: #0f172a;
            color: #fff;
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
        }
        .form-control {
            background: #020617;
            color: #fff;
            border: 1px solid #334155;
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .form-control:focus {
            background: #020617;
            color: #fff;
            border-color: #6366f1;
            box-shadow: none;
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
    <h3 class="text-center mb-3">Register</h3>

    <form method="POST">
        <input type="text" name="firstName" class="form-control mb-3" placeholder="First Name" required>
        <input type="text" name="lastName" class="form-control mb-3" placeholder="Last Name" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button name="register" class="btn btn-primary w-100">Register</button>

        <p class="text-center mt-3">
            Already have an account?
            <a href="index.php" class="text-info">Login</a>
        </p>
    </form>
</div>

<!-- SweetAlert -->
<?php if ($success): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Registration Successful',
    text: 'Your account has been created!',
    confirmButtonColor: '#6366f1'
}).then(() => {
    window.location.href = "index.php";
});
</script>
<?php elseif ($error): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?php echo $error; ?>',
    confirmButtonColor: '#f87171'
});
</script>
<?php endif; ?>

</body>
</html>
