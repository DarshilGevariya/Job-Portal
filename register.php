<?php
include("../config/db.php");

if (isset($_POST['register'])) {

    $company_name = $_POST['company_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $check = "SELECT id FROM employers WHERE email = '$email'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {

    $error = "This email is already registered. Please login.";

} else {

    $sql = "INSERT INTO employers (company_name, email, password)
            VALUES ('$company_name', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php?registered=1");
        exit();
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Register | Employer</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="../public/index.php">Home</a></li>
        <li><a href="../public/jobs.php">Jobs</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Employer Registration</h2>
    <?php if (isset($error)) { ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>


    <form method="POST" action="">
    <input type="text" name="company_name" placeholder="Company Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>

<p style="margin-top:15px;">
    Already registered?
    <a href="login.php">Login here</a>
</p>
</div>

</body>
</html>
