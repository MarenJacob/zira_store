<?php
include("../config/app.php");
include("../config/database.php");
include("../config/session.php");
include("../includes/navbar.php");

$page = basename($_SERVER['PHP_SELF']);

if(isset($_GET['registered'])){
    echo "<div class='success-banner'>Account created successfully. Please login.</div>";
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['fullname'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../index.php");
    }

    exit();
}

        $error = "Incorrect password.";
    } else {

        $error = "Account not found.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Zira Store</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="auth-page">


<div class="auth-container">

    <div class="auth-card">

        <h2>Login</h2>

        <?php if($error): ?>
            <div class="error-banner"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="email"
                   name="email"
                   placeholder="Email Address"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>

            <button class="btn btn-primary full-width">

                Login

            </button>

        </form>

        <p style="margin-top:20px;">
            Don't have an account?

            <a href="register.php">
                Register Here
            </a>
        </p>

    </div>

</div>

</body>
</html>