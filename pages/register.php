<?php
include("../config/app.php");
include("../config/database.php");
include("../config/session.php");
include("../includes/navbar.php");

$page = basename($_SERVER['PHP_SELF']);

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    if(strlen($password) < 6){

        $error = "Password must be at least 6 characters.";

    } else {

        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email=?"
        );

        $check->bind_param("s", $email);

        $check->execute();

        $check_result = $check->get_result();

        if($check_result->num_rows > 0){

            $error = "Email already exists.";

        } else {

            $hashed = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users
                (fullname,email,password,phone)
                VALUES (?,?,?,?)"
            );

            $stmt->bind_param(
                "ssss",
                $fullname,
                $email,
                $hashed,
                $phone
            );

            if($stmt->execute()){

                $success =
                "Account created successfully.";
                
            header("Location: login.php?registered=1");
            exit();

            }else{

                $error =
                "Registration failed.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Zira Store</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="auth-page">


<div class="auth-container">

    <div class="auth-card">

        <h2>Create Account</h2>

        <?php if($success): ?>
            <div class="success-banner">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="error-banner">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="text"
                   name="fullname"
                   placeholder="Full Name"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Email Address"
                   required>

            <input type="text"
                   name="phone"
                   placeholder="Phone Number">

            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>

            <button class="btn btn-primary full-width">

                Register

            </button>

        </form>

    </div>

</div>

</body>
</html>