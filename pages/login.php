<?php

include("../config/app.php");
include("../config/database.php");
include("../config/session.php");

/*
|--------------------------------------------------------------------------
| REDIRECT IF ALREADY LOGGED IN
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['user_id'])) {

    if (
        isset($_SESSION['role']) &&
        $_SESSION['role'] === 'admin'
    ) {
        header("Location: ../admin/index.php");
        exit();
    }

    header("Location: ../index.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| ALERTS
|--------------------------------------------------------------------------
*/

$success = "";
$error = "";

if (isset($_GET['registered'])) {
    $success = "Account created successfully. Please login.";
}

/*
|--------------------------------------------------------------------------
| LOGIN PROCESS
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (
                password_verify(
                    $password,
                    $user['password']
                )
            ) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['fullname'];

                /*
                |--------------------------------------------------------------------------
                | STANDARDIZED ROLE SYSTEM
                |--------------------------------------------------------------------------
                */

                $_SESSION['role'] = $user['role'];
                $_SESSION['user_role'] = $user['role'];

                /*
                |--------------------------------------------------------------------------
                | REDIRECT
                |--------------------------------------------------------------------------
                */

                if ($user['role'] === 'admin') {

                    header("Location: ../admin/index.php");
                    exit();

                } else {

                    header("Location: ../index.php");
                    exit();
                }

            } else {

                $error = "Incorrect password.";
            }

        } else {

            $error = "Account not found.";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login | Zira Store</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body class="auth-page">

<?php include("../includes/navbar.php"); ?>

<div class="auth-wrapper">

    <div class="auth-card glass-card fade-up">

        <div class="auth-header">

            <h1>Welcome Back</h1>

            <p>

                Login to continue shopping at
                Zira Store

            </p>

        </div>

        <?php if (!empty($success)): ?>

            <div class="success-banner">

                <?= htmlspecialchars($success) ?>

            </div>

        <?php endif; ?>

        <?php if (!empty($error)): ?>

            <div class="error-banner">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>

        <form method="POST" autocomplete="off">

            <div class="form-group">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required>

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required>

            </div>

            <button
                type="submit"
                class="btn btn-primary full-width">

                Login

            </button>

        </form>

        <div class="auth-footer">

            <p>

                Don't have an account?

                <a href="register.php">

                    Create One

                </a>

            </p>

        </div>

    </div>

</div>

<script src="../js/script.js"></script>

</body>

</html>