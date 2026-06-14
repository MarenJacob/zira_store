<?php
include("../config/app.php");
include("../config/database.php");
include("../config/session.php");
include("../includes/navbar.php");

$page = basename($_SERVER['PHP_SELF']);

redirect_if_not_logged_in();

$user_id = $_SESSION['user_id'];

$success = "";
$error = "";
$update_img = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if(
        isset($_FILES['profile_image'])
        &&
        $_FILES['profile_image']['error']==0
    ){

        $target_dir =
        "../images/profiles/";

        if(!is_dir($target_dir)){

            mkdir($target_dir,0777,true);
        }

        $ext =
        pathinfo(
            $_FILES['profile_image']['name'],
            PATHINFO_EXTENSION
        );

        $filename =
        "user_" .
        $user_id .
        "." .
        $ext;

        move_uploaded_file(
            $_FILES['profile_image']['tmp_name'],
            $target_dir . $filename
        );

        $update_img =
        ", profile_image='$filename'";

        $_SESSION['profile_image'] =
        $filename;
    }

    $sql = "
    UPDATE users
    SET
    fullname='$fullname',
    phone='$phone',
    address='$address'
    $update_img
    WHERE user_id=$user_id
    ";

    if(mysqli_query($conn,$sql)){

        $_SESSION['user_name']=$fullname;

        $success =
        "Profile updated successfully.";

    }else{

        $error =
        "Update failed.";
    }
}

$user =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM users WHERE user_id=$user_id"
));

?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<link rel="stylesheet"
href="../css/style.css">
</head>

<body>


<div class="profile-container">

<h1>My Profile</h1>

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

<form method="POST"
enctype="multipart/form-data">

<img
class="big-avatar"
src="../images/profiles/<?=
htmlspecialchars(
$user['profile_image']
)
?>">

<input
type="file"
name="profile_image">

<input
type="text"
name="fullname"
value="<?= htmlspecialchars($user['fullname']) ?>"
required>

<input
type="email"
value="<?= htmlspecialchars($user['email']) ?>"
disabled>

<input
type="text"
name="phone"
value="<?= htmlspecialchars($user['phone']) ?>">

<textarea
name="address"><?= htmlspecialchars($user['address']) ?></textarea>

<button
class="btn btn-primary">

Update Profile

</button>

</form>

</div>

</body>
</html>